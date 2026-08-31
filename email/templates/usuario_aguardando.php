<?php
return [
    'subject' => 'Cadastro recebido',
    'body' => '
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
</head>
<body style="margin:0;padding:0;background:#f4f4f4;font-family:Arial,sans-serif;">
  <table width="100%" cellpadding="0" cellspacing="0" style="padding:30px;background:#f4f4f4;">
    <tr>
      <td align="center">

        <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:8px;overflow:hidden;box-shadow:0 2px 6px rgba(0,0,0,.1);">

          <!-- HEADER -->
          <tr>
            <td style="background:#111827;color:#fff;padding:20px;text-align:center;font-size:22px;font-weight:bold;">
              Cadastro recebido
            </td>
          </tr>

          <!-- BODY -->
          <tr>
            <td style="padding:30px;color:#333;font-size:15px;line-height:1.6;">

              <p style="font-size:16px;">
                Olá, <strong>{{nome}}</strong>,
              </p>

              <p>
                Seu cadastro foi recebido com sucesso em nosso sistema.
              </p>

              <p>
                No momento ele está em <strong>análise</strong>.
              </p>

              <p>
                Você receberá outro e-mail assim que sua conta for aprovada.
              </p>

              <a href="https://clubeindicacoes.iagomuniz.com.br/"
                 style="display:inline-block;margin-top:25px;padding:12px 22px;
                        background:#2563eb;color:#fff;text-decoration:none;
                        border-radius:6px;font-size:14px;">
                Acessar o site
              </a>

              <p style="margin-top:30px;font-size:13px;color:#666;">
                Atenciosamente,<br>
                Equipe G&C tecnologia 
              </p>

            </td>
          </tr>

          <!-- FOOTER -->
          <tr>
            <td style="background:#f1f5f9;padding:15px;text-align:center;font-size:12px;color:#555;">
              © '.date('Y').' clube de indicacoes 
            </td>
          </tr>

        </table>

      </td>
    </tr>
  </table>
</body>
</html>
    '
];
