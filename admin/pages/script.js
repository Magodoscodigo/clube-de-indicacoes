let indicadorAtual = null;
let projetosSelecionados = [];

function abrirPagamento(indicadorId) {
    indicadorAtual = indicadorId;
    
    const modal = document.getElementById('modalPagamento');
    const overlay = document.getElementById('modalOverlay');

    // Mostrar loading no modal
    document.getElementById('dadosIndicador').innerHTML = '<p>Carregando dados...</p>';
    document.getElementById('listaProjetos').innerHTML = '<p>Carregando projetos...</p>';
    document.getElementById('total').textContent = '0.00';
    
    modal.style.display = 'block';
    overlay.style.display = 'block';

    fetch('../../api/pagamento_dados.php?id=' + indicadorId)
        .then(r => r.json())
        .then(d => {
            // Dados bancários do indicador
            document.getElementById('dadosIndicador').innerHTML = `
                <div style="margin-bottom: 8px;">
                    <strong style="color: var(--text)">Dados Bancários:</strong>
                </div>
                <div style="font-size: 13px; line-height: 1.5;">
                    <span style="color: var(--muted)">Banco:</span> ${d.usuario.banco || 'Não informado'}<br>
                    <span style="color: var(--muted)">Agência:</span> ${d.usuario.agencia || 'Não informada'}<br>
                    <span style="color: var(--muted)">Conta:</span> ${d.usuario.conta || 'Não informada'}<br>
                    <span style="color: var(--muted)">PIX:</span> ${d.usuario.pix || 'Não informado'}
                </div>
            `;

            // Lista de projetos com checkboxes estilizados
            let html = '<div style="max-height: 250px; overflow-y: auto; padding-right: 8px;">';
            d.projetos.forEach(p => {
                const comissao = Number(p.comissao).toFixed(2);
                html += `
                    <div style="
                        display: flex;
                        align-items: center;
                        padding: 12px;
                        margin-bottom: 8px;
                        background: rgba(30, 41, 59, 0.3);
                        border-radius: 8px;
                        border: 1px solid transparent;
                        transition: all 0.2s;
                        cursor: pointer;
                    " onclick="this.querySelector('input').click()">
                        <input 
                            type="checkbox" 
                            value="${p.id}" 
                            data-valor="${p.comissao}"
                            style="
                                margin-right: 12px;
                                width: 16px;
                                height: 16px;
                                cursor: pointer;
                            "
                            onchange="atualizarTotal()"
                        >
                        <div>
                            <div style="font-weight: 500; color: var(--text); font-size: 14px;">
                                ${p.nome}
                            </div>
                            <div style="font-size: 13px; color: var(--success); margin-top: 2px;">
                                Comissão: R$ ${comissao}
                            </div>
                        </div>
                    </div>
                `;
            });
            html += '</div>';
            
            document.getElementById('listaProjetos').innerHTML = html;
            atualizarTotal();
        })
        .catch(error => {
            console.error('Erro:', error);
            document.getElementById('dadosIndicador').innerHTML = `
                <div style="color: var(--danger); padding: 16px; text-align: center;">
                    Erro ao carregar dados. Tente novamente.
                </div>
            `;
        });
}

function atualizarTotal() {
    let total = 0;
    document.querySelectorAll('#listaProjetos input:checked')
        .forEach(i => total += parseFloat(i.dataset.valor));
    
    document.getElementById('total').innerText = total.toFixed(2);
}

function confirmarPagamento() {
    let ids = [];
    let total = 0;

    document.querySelectorAll('#listaProjetos input:checked')
        .forEach(i => {
            ids.push(i.value);
            total += parseFloat(i.dataset.valor);
        });

    if (!ids.length) {
        // Modal de erro mais elegante
        const modal = document.getElementById('modalPagamento');
        const originalContent = modal.innerHTML;
        
        modal.innerHTML = `
            <h3 style="color: var(--danger);">Atenção</h3>
            <div style="padding: 20px 0;">
                <p>Selecione ao menos um projeto para continuar.</p>
            </div>
            <div style="text-align: right; margin-top: 20px;">
                <button onclick="document.getElementById('modalPagamento').innerHTML = originalContent; atualizarTotal()">
                    Voltar
                </button>
            </div>
        `;
        return;
    }

    // Mostrar confirmação
    if (!confirm(`Confirmar pagamento de R$ ${total.toFixed(2)} para este indicador?`)) {
        return;
    }

    // Botão de loading
    const confirmBtn = document.querySelector('#modalPagamento button:first-of-type');
    const originalBtnText = confirmBtn.textContent;
    confirmBtn.textContent = 'Processando...';
    confirmBtn.disabled = true;

    fetch('../../api/marcar_pago.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({
            indicador_id: indicadorAtual,
            projetos: ids
        })
    })
    .then(r => r.json())
    .then(resp => {
        if (resp.success) {
            // Feedback visual de sucesso
            const modal = document.getElementById('modalPagamento');
            modal.innerHTML = `
                <div style="text-align: center; padding: 30px 20px;">
                    <div style="
                        width: 60px;
                        height: 60px;
                        margin: 0 auto 20px;
                        background: rgba(34, 197, 94, 0.2);
                        border-radius: 50%;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                    ">
                        <span style="font-size: 28px;">✓</span>
                    </div>
                    <h3 style="color: var(--success); margin-bottom: 10px;">Sucesso!</h3>
                    <p>Pagamento registrado com sucesso.</p>
                    <button onclick="location.reload()" style="
                        margin-top: 20px;
                        padding: 10px 30px;
                        background: rgba(34, 197, 94, 0.15);
                        color: var(--success);
                        border: 1px solid rgba(34, 197, 94, 0.3);
                        border-radius: 10px;
                        cursor: pointer;
                    ">
                        OK
                    </button>
                </div>
            `;
        } else {
            alert('Erro: ' + (resp.error || 'Ocorreu um erro ao processar o pagamento'));
            confirmBtn.textContent = originalBtnText;
            confirmBtn.disabled = false;
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('Erro de conexão. Tente novamente.');
        confirmBtn.textContent = originalBtnText;
        confirmBtn.disabled = false;
    });
}

function fecharModal() {
    const modal = document.getElementById('modalPagamento');
    const overlay = document.getElementById('modalOverlay');
    modal.style.display = 'none';
    overlay.style.display = 'none';
    
    // Resetar variáveis
    indicadorAtual = null;
    projetosSelecionados = [];
}

// Adicionar evento de tecla ESC para fechar modal
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        fecharModal();
    }
});

// Adicionar overlay para o modal (se ainda não existir)
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('modalPagamento');
    const overlay = document.getElementById('modalOverlay');
    
    if (!overlay) {
        const overlay = document.createElement('div');
        overlay.className = 'modal-overlay';
        overlay.id = 'modalOverlay';
        overlay.onclick = fecharModal;
        document.body.appendChild(overlay);
    }
    
    // Estilizar botões do modal (se necessário)
    const modalButtons = modal.querySelectorAll('button');
    modalButtons.forEach((btn, index) => {
        if (index === 0) { // Botão confirmar
            btn.style.background = 'rgba(34, 197, 94, 0.15)';
            btn.style.color = 'var(--success)';
            btn.style.border = '1px solid rgba(34, 197, 94, 0.3)';
        } else { // Botão cancelar
            btn.style.background = 'rgba(239, 68, 68, 0.15)';
            btn.style.color = 'var(--danger)';
            btn.style.border = '1px solid rgba(239, 68, 68, 0.3)';
        }
        btn.style.padding = '10px 20px';
        btn.style.borderRadius = '10px';
        btn.style.fontSize = '14px';
        btn.style.fontWeight = '500';
        btn.style.cursor = 'pointer';
        btn.style.marginRight = '10px';
        btn.style.transition = 'all 0.2s';
        
        btn.addEventListener('mouseenter', function() {
            if (index === 0) {
                this.style.background = 'rgba(34, 197, 94, 0.25)';
            } else {
                this.style.background = 'rgba(239, 68, 68, 0.25)';
            }
        });
        
        btn.addEventListener('mouseleave', function() {
            if (index === 0) {
                this.style.background = 'rgba(34, 197, 94, 0.15)';
            } else {
                this.style.background = 'rgba(239, 68, 68, 0.15)';
            }
        });
    });
});