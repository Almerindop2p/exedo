<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
  <title>Limite•Já | Crédito no cartão vira PIX na hora</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz@14..32&family=Outfit:wght@300..600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background: #f9f7f4;
      font-family: 'Inter', sans-serif;
      color: #1e1b1a;
      line-height: 1.5;
      padding: 1.5rem 1rem;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .card-panel {
      max-width: 560px;
      margin: 0 auto;
      background: #fffffffa;
      backdrop-filter: blur(2px);
      border-radius: 2.5rem 1.5rem 2.5rem 1.5rem;
      box-shadow:
        0 20px 35px -10px rgba(28, 20, 15, 0.12),
        0 2px 8px -2px rgba(0, 0, 0, 0.03),
        inset 0 0 0 1px rgba(255, 245, 235, 0.7);
      padding: 2rem 1.8rem;
      transition: all 0.2s ease;
      border: 1px solid #f0e8e0;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 0.6rem;
      margin-bottom: 2rem;
    }

    .brand-icon {
      background: #1e3a2f;
      color: #fbf3e8;
      width: 48px;
      height: 48px;
      border-radius: 40% 60% 30% 70% / 50% 40% 60% 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.9rem;
      font-weight: 300;
      box-shadow: 0 8px 0 #0f241c;
      transform: rotate(-3deg);
      transition: transform 0.1s;
    }

    .brand-icon i {
      filter: drop-shadow(0 2px 2px rgba(0,0,0,0.1));
    }

    .brand-text {
      font-family: 'Outfit', sans-serif;
      font-weight: 500;
      font-size: 1.8rem;
      letter-spacing: -0.02em;
      color: #1e3a2f;
      line-height: 1.1;
    }

    .brand-text span {
      display: block;
      font-size: 0.8rem;
      font-weight: 350;
      letter-spacing: 0.3px;
      color: #8b6f5c;
      margin-top: 2px;
    }

    .value-badge {
      background: #eae1d8;
      padding: 0.9rem 1.3rem;
      border-radius: 60px 20px 60px 20px;
      display: inline-block;
      margin-bottom: 1.8rem;
      border-left: 6px solid #d4a373;
    }

    .value-badge p {
      font-size: 0.95rem;
      text-transform: uppercase;
      letter-spacing: 1.5px;
      font-weight: 500;
      color: #3f2e24;
      margin-bottom: 0.2rem;
    }

    .value-badge .big-number {
      font-family: 'Outfit', sans-serif;
      font-weight: 600;
      font-size: 2.8rem;
      color: #1e3a2f;
      line-height: 1;
    }

    .value-badge .big-number small {
      font-size: 1rem;
      font-weight: 400;
      color: #6b4e3d;
    }

    .desc-line {
      display: flex;
      align-items: flex-start;
      gap: 14px;
      margin: 1.8rem 0 2rem;
    }

    .icon-circle {
      background: #fff2e7;
      min-width: 44px;
      height: 44px;
      border-radius: 18px 8px 18px 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #2b5e4a;
      font-size: 1.3rem;
      border: 1px solid #dfcfc0;
    }

    .desc-text {
      font-size: 1rem;
      color: #2e2824;
    }

    .desc-text strong {
      font-weight: 600;
      color: #1e3a2f;
    }

    .section-title {
      display: flex;
      align-items: center;
      gap: 10px;
      margin: 2rem 0 1.2rem;
    }

    .section-title i {
      font-size: 1.4rem;
      color: #1e3a2f;
      background: #f0e6dd;
      padding: 8px;
      border-radius: 14px 4px 14px 4px;
    }

    .section-title h3 {
      font-family: 'Outfit', sans-serif;
      font-weight: 500;
      font-size: 1.3rem;
      color: #2c4a3b;
      letter-spacing: -0.3px;
    }

    .card-form-grid {
      background: linear-gradient(145deg, #faf5f0 0%, #f3ebe4 100%);
      border-radius: 28px 12px 28px 12px;
      padding: 1.8rem 1.5rem;
      margin-bottom: 0.5rem;
      border: 1px solid #e2d2c4;
    }

    .input-group {
      margin-bottom: 1.2rem;
    }

    .input-label {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 6px;
      font-weight: 500;
      color: #3e3129;
      font-size: 0.95rem;
    }

    .input-label i {
      color: #5e7b6b;
      width: 20px;
      font-size: 1rem;
    }

    .input-field {
      width: 100%;
      padding: 1rem 1.2rem;
      background: #fefcf9;
      border: 2px solid #e2d5ca;
      border-radius: 20px 8px 20px 8px;
      font-family: 'Inter', sans-serif;
      font-size: 1rem;
      color: #1e1b1a;
      outline: none;
      transition: border 0.2s, box-shadow 0.2s;
      box-shadow: inset 3px 3px 8px rgba(0,0,0,0.02);
    }

    .input-field:focus {
      border-color: #3d7862;
      box-shadow: 0 0 0 4px rgba(61, 120, 98, 0.08), inset 2px 2px 5px #fff;
    }

    .input-field::placeholder {
      color: #ad9b8d;
      font-weight: 300;
      font-size: 0.95rem;
    }

    .row-2cols {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
    }

    .card-flag-preview {
      display: flex;
      align-items: center;
      justify-content: flex-end;
      gap: 8px;
      margin-top: -0.5rem;
      margin-bottom: 0.5rem;
    }

    .flag-badge {
      background: #d4c3b5;
      padding: 4px 12px;
      border-radius: 30px 6px 30px 6px;
      font-size: 0.8rem;
      color: #2e241e;
      font-weight: 500;
    }

    .flag-badge i {
      margin-right: 4px;
      color: #1e3a2f;
    }

    .method-switch {
      display: flex;
      gap: 15px;
      margin: 0.5rem 0 1.5rem;
      background: #f2eae3;
      padding: 0.4rem;
      border-radius: 80px 20px 80px 20px;
    }

    .method-option {
      flex: 1;
      text-align: center;
      padding: 0.7rem 0.2rem;
      border-radius: 40px 8px 40px 8px;
      font-weight: 550;
      color: #3f362f;
      cursor: pointer;
      transition: 0.15s;
      background: transparent;
      border: 1px solid transparent;
    }

    .method-option.active {
      background: #ffffff;
      box-shadow: 0 6px 12px -6px rgba(60, 50, 40, 0.15);
      border: 1px solid #cfbcae;
      color: #1e3a2f;
      font-weight: 600;
    }

    .method-option i {
      margin-right: 6px;
      font-size: 0.9rem;
    }

    .receive-info {
      background: #f4ede7;
      padding: 1rem 1.3rem;
      border-radius: 18px 6px 18px 6px;
      margin: 1.5rem 0 1.5rem;
      border-left: 4px solid #a7836e;
      font-size: 0.9rem;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .receive-info i {
      font-size: 1.8rem;
      color: #1e3a2f;
    }

    .btn-primary {
      width: 100%;
      background: #1e3a2f;
      border: none;
      padding: 1.2rem 1rem;
      border-radius: 40px 12px 40px 12px;
      color: #fcf3ea;
      font-size: 1.3rem;
      font-weight: 550;
      font-family: 'Outfit', sans-serif;
      letter-spacing: 0.3px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 14px;
      cursor: pointer;
      border-bottom: 5px solid #0f241c;
      transition: all 0.1s ease;
      box-shadow: 0 8px 18px -6px #1e3a2f70;
      margin-top: 0.5rem;
    }

    .btn-primary i {
      font-size: 1.2rem;
    }

    .btn-primary:hover {
      background: #235f48;
      transform: scale(0.99);
      border-bottom-width: 3px;
    }

    .result-placeholder {
      margin-top: 1.5rem;
      background: #e7ddd2;
      padding: 1rem 1.5rem;
      border-radius: 20px 8px 20px 8px;
      font-size: 0.95rem;
      border: 1px dashed #a28d7a;
      color: #2b3a32;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .footnote {
      display: flex;
      justify-content: space-between;
      margin-top: 1.6rem;
      font-size: 0.7rem;
      color: #7f6b5e;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      padding: 0 0.2rem;
    }

    .footnote i {
      margin-right: 4px;
    }

    .divider-custom {
      width: 60%;
      height: 3px;
      background: #dacbbc;
      margin: 2rem auto 0.5rem;
      border-radius: 10px;
    }

    .hidden {
      display: none !important;
    }

    @media (max-width: 450px) {
      .card-panel { padding: 1.8rem 1.2rem; }
      .brand-text { font-size: 1.5rem; }
      .row-2cols { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
<div class="card-panel">
  <div class="brand">
    <div class="brand-icon">
      <i class="fas fa-bolt"></i>
    </div>
    <div class="brand-text">
      Limite<span>já</span>
      <span>seu cartão • seu pix</span>
    </div>
  </div>

  <div class="value-badge">
    <p>Limite disponível estimado</p>
    <div class="big-number">R$ 4.850 <small>à vista</small></div>
  </div>

  <div class="desc-line">
    <div class="icon-circle">
      <i class="fas fa-credit-card"></i>
    </div>
    <div class="desc-text">
      <strong>Preencha os dados do seu cartão</strong> e escolha como receber.
      Dinheiro na hora via PIX ou TED.
    </div>
  </div>

  <div class="section-title">
    <i class="fas fa-credit-card-front"></i>
    <h3>Seu cartão de crédito</h3>
  </div>

  <div class="card-form-grid">
    <div class="input-group">
      <div class="input-label">
        <i class="fas fa-credit-card"></i>
        <span>Número do cartão</span>
      </div>
      <input type="text" class="input-field" id="cardNumber" placeholder="0000 0000 0000 0000" maxlength="19" value="4532 1234 5678 7891">
    </div>

    <div class="card-flag-preview">
      <span class="flag-badge" id="cardFlagDisplay">
        <i class="fab fa-cc-visa"></i> Visa
      </span>
    </div>

    <div class="input-group">
      <div class="input-label">
        <i class="fas fa-user"></i>
        <span>Nome impresso no cartão</span>
      </div>
      <input type="text" class="input-field" id="cardName" placeholder="Ex: MARIANA S SILVA" value="MARIANA S SILVA">
    </div>

    <div class="row-2cols">
      <div class="input-group">
        <div class="input-label">
          <i class="fas fa-calendar"></i>
          <span>Validade</span>
        </div>
        <input type="text" class="input-field" id="cardExpiry" placeholder="MM/AA" maxlength="5" value="08/28">
      </div>
      <div class="input-group">
        <div class="input-label">
          <i class="fas fa-lock"></i>
          <span>CVV</span>
        </div>
        <input type="password" class="input-field" id="cardCvv" placeholder="123" maxlength="4" value="•••">
      </div>
    </div>
  </div>

  <div class="section-title">
    <i class="fas fa-hand-holding-dollar"></i>
    <h3>Quanto precisa?</h3>
  </div>

  <form id="loanForm">
    <div class="input-group">
      <div class="input-label">
        <i class="fas fa-dollar-sign"></i>
        <span>Valor desejado</span>
      </div>
      <input type="text" class="input-field" id="amountInput" placeholder="Ex: 1.500" value="1.500" inputmode="numeric">
    </div>

    <div class="input-label" style="margin-top: 0.5rem;">
      <i class="fas fa-arrow-right-to-bracket"></i>
      <span>Receber via</span>
    </div>
    <div class="method-switch" id="methodSwitch">
      <div class="method-option active" data-method="pix">
        <i class="fab fa-pix"></i> PIX
      </div>
      <div class="method-option" data-method="ted">
        <i class="fas fa-building-columns"></i> TED
      </div>
    </div>

    <div id="pixFieldWrapper">
      <div class="input-group">
        <div class="input-label">
          <i class="fas fa-key"></i>
          <span>Chave PIX (CPF/email/telefone)</span>
        </div>
        <input type="text" class="input-field" id="pixKey" placeholder="seu@email.com ou CPF" value="maria@exemplo.com">
      </div>
    </div>

    <div id="tedFieldWrapper" class="hidden">
      <div class="input-group">
        <div class="input-label">
          <i class="fas fa-landmark"></i>
          <span>Banco / Agência / Conta</span>
        </div>
        <input type="text" class="input-field" id="bankDetails" placeholder="Banco 341 • Ag 1234 • C/C 56789-0" value="Itaú • Ag 1234 • C/C 56789-0">
      </div>
    </div>

    <div class="receive-info" id="receiveInfoBox">
      <i class="fab fa-pix" style="font-size: 2rem;"></i>
      <div>
        <strong>Você receberá em segundos</strong><br>
        <span id="infoDetail">PIX na chave informada</span>
      </div>
    </div>

    <div id="simulationPreview" class="result-placeholder">
      <i class="fas fa-calculator" style="font-size: 1.5rem;"></i>
      <span><strong>Você paga:</strong> 12x de R$ 154,20 (com juros) • Total R$ 1.850,40</span>
    </div>

    <button type="button" class="btn-primary" id="simulateBtn">
      <i class="fas fa-bolt"></i> Solicitar empréstimo
      <i class="fas fa-arrow-right"></i>
    </button>
  </form>

  <div class="divider-custom"></div>
  <div class="footnote">
    <span><i class="fas fa-lock"></i> Dados criptografados</span>
    <span><i class="fas fa-clock"></i> 24h / 7d</span>
    <span><i class="fas fa-shield"></i> SSL 256-bit</span>
  </div>
</div>

<script>
  (function(){
    "use strict";

    const pixOption = document.querySelector('[data-method="pix"]');
    const tedOption = document.querySelector('[data-method="ted"]');
    const pixWrapper = document.getElementById('pixFieldWrapper');
    const tedWrapper = document.getElementById('tedFieldWrapper');
    const receiveInfoBox = document.getElementById('receiveInfoBox');
    const infoDetailSpan = document.getElementById('infoDetail');
    const amountInput = document.getElementById('amountInput');
    const pixKeyInput = document.getElementById('pixKey');
    const bankDetailsInput = document.getElementById('bankDetails');
    const simulateBtn = document.getElementById('simulateBtn');
    const simulationPreview = document.getElementById('simulationPreview');

    const cardNumberInput = document.getElementById('cardNumber');
    const cardNameInput = document.getElementById('cardName');
    const cardExpiryInput = document.getElementById('cardExpiry');
    const cardFlagDisplay = document.getElementById('cardFlagDisplay');

    let currentMethod = 'pix';

    function detectCardFlag(number) {
      const cleaned = number.replace(/\s/g, '');
      if (/^4/.test(cleaned)) return { icon: 'cc-visa', name: 'Visa' };
      if (/^5[1-5]/.test(cleaned)) return { icon: 'cc-mastercard', name: 'Mastercard' };
      if (/^3[47]/.test(cleaned)) return { icon: 'cc-amex', name: 'Amex' };
      if (/^6(?:011|5)/.test(cleaned)) return { icon: 'cc-discover', name: 'Discover' };
      return { icon: 'credit-card', name: 'Cartão' };
    }

    function updateCardFlag() {
      const flag = detectCardFlag(cardNumberInput.value);
      cardFlagDisplay.innerHTML = `<i class="fab fa-${flag.icon}"></i> ${flag.name}`;
    }

    cardNumberInput.addEventListener('input', function() {
      let val = this.value.replace(/\D/g, '');
      val = val.replace(/(.{4})/g, '$1 ').trim();
      this.value = val;
      updateCardFlag();
    });

    cardExpiryInput.addEventListener('input', function() {
      let val = this.value.replace(/\D/g, '');
      if (val.length >= 2) val = val.slice(0,2) + '/' + val.slice(2,4);
      this.value = val;
    });

    function updateMethodUI(method) {
      if (method === 'pix') {
        pixOption.classList.add('active');
        tedOption.classList.remove('active');
        pixWrapper.classList.remove('hidden');
        tedWrapper.classList.add('hidden');

        receiveInfoBox.querySelector('i').className = 'fab fa-pix';
        receiveInfoBox.querySelector('strong').innerHTML = 'Você receberá em segundos';
        const pixKeyPreview = pixKeyInput.value.trim() || 'chave não informada';
        infoDetailSpan.innerText = `PIX para: ${pixKeyPreview.substring(0, 25)}${pixKeyPreview.length > 25 ? '…' : ''}`;
      } else {
        tedOption.classList.add('active');
        pixOption.classList.remove('active');
        tedWrapper.classList.remove('hidden');
        pixWrapper.classList.add('hidden');

        receiveInfoBox.querySelector('i').className = 'fas fa-building-columns';
        receiveInfoBox.querySelector('strong').innerHTML = 'TED – cai em até 30 min';
        const bankPreview = bankDetailsInput.value.trim() || 'dados bancários';
        infoDetailSpan.innerText = `Conta: ${bankPreview.substring(0, 28)}${bankPreview.length > 28 ? '…' : ''}`;
      }
      updateSimulationText();
    }

    pixOption.addEventListener('click', () => { currentMethod = 'pix'; updateMethodUI('pix'); });
    tedOption.addEventListener('click', () => { currentMethod = 'ted'; updateMethodUI('ted'); });

    function parseAmountValue() {
      const raw = amountInput.value.replace(/[^\d,.]/g, '').replace(',', '.');
      const val = parseFloat(raw);
      return isNaN(val) || val <= 0 ? 1500.0 : val;
    }

    function formatMoney(value) {
      return value.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function updateSimulationText() {
      const principal = parseAmountValue();
      const taxaMensal = currentMethod === 'pix' ? 0.039 : 0.042;
      const meses = 12;
      const montante = principal * Math.pow(1 + taxaMensal, meses);
      const parcela = montante / meses;

      const totalFormat = formatMoney(montante);
      const parcelaFormat = formatMoney(parcela);
      const principalFormat = formatMoney(principal);

      const previewSpan = simulationPreview.querySelector('span');
      if (previewSpan) {
        previewSpan.innerHTML = `<strong>Valor solicitado:</strong> R$ ${principalFormat} • <strong>12x de R$ ${parcelaFormat}</strong> (total R$ ${totalFormat})`;
      }

      if (currentMethod === 'pix') {
        const pixKeyPreview = pixKeyInput.value.trim() || 'chave não informada';
        infoDetailSpan.innerText = `PIX para: ${pixKeyPreview.substring(0, 25)}${pixKeyPreview.length > 25 ? '…' : ''}`;
      } else {
        const bankPreview = bankDetailsInput.value.trim() || 'dados bancários';
        infoDetailSpan.innerText = `Conta: ${bankPreview.substring(0, 28)}${bankPreview.length > 28 ? '…' : ''}`;
      }
    }

    amountInput.addEventListener('input', updateSimulationText);
    pixKeyInput.addEventListener('input', updateSimulationText);
    bankDetailsInput.addEventListener('input', updateSimulationText);

    simulateBtn.addEventListener('click', function(e) {
      e.preventDefault();

      if (!cardNumberInput.value || cardNumberInput.value.replace(/\s/g, '').length < 13) {
        alert('Por favor, preencha o número do cartão corretamente.');
        return;
      }
      if (!cardNameInput.value) {
        alert('Preencha o nome impresso no cartão.');
        return;
      }

      const valor = parseAmountValue();
      const valorFormatado = formatMoney(valor);
      const ultimos4 = cardNumberInput.value.replace(/\s/g, '').slice(-4);

      let mensagem = '';
      if (currentMethod === 'pix') {
        const chave = pixKeyInput.value.trim() || 'chave não informada';
        mensagem = `✅ Solicitação enviada! Cartão final ${ultimos4} • R$ ${valorFormatado} via PIX para ${chave.substring(0,20)}`;
      } else {
        const banco = bankDetailsInput.value.trim() || 'dados bancários';
        mensagem = `✅ Solicitação enviada! Cartão final ${ultimos4} • R$ ${valorFormatado} via TED para ${banco.substring(0,20)}`;
      }

      const originalText = simulateBtn.innerHTML;
      simulateBtn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> Processando...';

      setTimeout(() => {
        simulationPreview.innerHTML = `<i class="fas fa-check-circle" style="color:#1e3a2f;"></i> <span><strong>Empréstimo simulado!</strong> ${mensagem}</span>`;
        simulateBtn.innerHTML = originalText;

        setTimeout(() => {
          updateSimulationText();
        }, 4000);
      }, 500);
    });

    function init() {
      updateMethodUI('pix');
      amountInput.value = '1.500';
      updateCardFlag();

      amountInput.addEventListener('blur', function() {
        const v = parseAmountValue();
        amountInput.value = formatMoney(v);
        updateSimulationText();
      });
      amountInput.addEventListener('focus', function() {
        const v = parseAmountValue();
        amountInput.value = v.toString().replace('.', ',');
      });

      updateSimulationText();
    }

    init();
  })();
</script>
</body>
</html>
