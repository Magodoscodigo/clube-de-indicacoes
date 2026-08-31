<?php



require __DIR__ . '/../libs/PHPMailer/Exception.php';
require __DIR__ . '/../libs/PHPMailer/PHPMailer.php';
require __DIR__ . '/../libs/PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;


class MailService {

    private static function send($to, $template, $data = []) {
        $config = require __DIR__ . '/config/mail.php';
        $tpl = require __DIR__ . "/templates/$template.php";

        $body = $tpl['body'];
        foreach ($data as $k => $v) {
            $body = str_replace('{{'.$k.'}}', $v, $body);
        }

        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = $config['smtp']['host'];
        $mail->SMTPAuth = true;
        $mail->Username = $config['smtp']['user'];
        $mail->Password = $config['smtp']['pass'];
        $mail->SMTPSecure = 'tls';
        $mail->Port = $config['smtp']['port'];

        $mail->setFrom($config['smtp']['user'], 'Sistema');
        $mail->addAddress($to);
        $mail->isHTML(true);
        $mail->Subject = $tpl['subject'];
        $mail->Body = $body;

        $mail->send();
    }

    // EVENTOS 👇

    public static function novoUsuario($usuario) {
        self::send($usuario['email'], 'usuario_aguardando', $usuario);
        self::send(
            (require __DIR__ . '/config/mail.php')['admin_email'],
            'admin_novo_usuario',
            $usuario
        );
    }

    public static function usuarioAprovado($usuario) {
        self::send($usuario['email'], 'usuario_aprovado', $usuario);
    }

    public static function novoIndicado($indicador, $indicado) {
        self::send($indicador['email'], 'indicador_novo_indicado', [
            'nome' => $indicador['nome'],
            'indicado' => $indicado['nome']
        ]);

        self::send(
            (require __DIR__ . '/config/mail.php')['admin_email'],
            'admin_novo_indicado',
            [
                'indicador' => $indicador['nome'],
                'indicado' => $indicado['nome']
            ]
        );
    }
    public static function projetoAceito(array $indicador, array $projeto)
{
    $assunto = "Projeto aprovado 🎉";

    $html = "
        <h2>Olá {$indicador['nome']}!</h2>
        <p>Boas notícias!</p>
        <p>O projeto indicado por você foi <strong>APROVADO</strong>.</p>

        <p><strong>Cliente:</strong> {$projeto['nome']}</p>
        <p><strong>Serviço:</strong> {$projeto['servico']}</p>

        <br>
        <p>Em breve você poderá acompanhar o andamento pelo painel.</p>
        <p>— Equipe</p>
    ";

    self::enviar($indicador['email'], $assunto, $html);
}
public static function projetoRecusado(array $indicador, array $projeto)
{
    $assunto = "Projeto não aprovado";

    $html = "
        <h2>Olá {$indicador['nome']}!</h2>

        <p>O projeto indicado infelizmente não foi aprovado neste momento.</p>

        <p><strong>Cliente:</strong> {$projeto['nome']}</p>
        <p><strong>Serviço:</strong> {$projeto['servico']}</p>

        <br>
        <p>Mas continue indicando, novas oportunidades virão 👊</p>
        <p>— Equipe</p>
    ";

    self::enviar($indicador['email'], $assunto, $html);
}
public static function comissaoPaga(array $indicador, array $projeto)
{
    $assunto = "Comissão paga 💰";

    $valor = number_format($projeto['comissao'], 2, ',', '.');

    $html = "
        <h2>Olá {$indicador['nome']}!</h2>

        <p>Temos uma ótima notícia 😄</p>

        <p>Sua comissão foi <strong>PAGA</strong> com sucesso.</p>

        <p><strong>Projeto:</strong> {$projeto['nome']}</p>
        <p><strong>Valor da comissão:</strong> R$ {$valor}</p>

        <br>
        <p>Obrigado por fazer parte do nosso sistema de indicações.</p>
        <p>— Equipe</p>
    ";

    self::enviar($indicador['email'], $assunto, $html);
}




}
