<div class="calc-card">
  <div class="mb-4">
    <div class="d-flex justify-content-between">
      <label for="loanAmount" class="form-label fw-semibold">Loan amount</label>
      <span class="calc-value" id="amountOut">&#8377;5,00,000</span>
    </div>
    <input type="range" class="form-range" id="loanAmount" min="10000" max="5000000" step="10000" value="500000">
  </div>
  <div class="mb-4">
    <div class="d-flex justify-content-between">
      <label for="loanRate" class="form-label fw-semibold">Interest rate (p.a.)</label>
      <span class="calc-value" id="rateOut">10.0%</span>
    </div>
    <input type="range" class="form-range" id="loanRate" min="5" max="25" step="0.25" value="10">
  </div>
  <div class="mb-4">
    <div class="d-flex justify-content-between">
      <label for="loanTenure" class="form-label fw-semibold">Tenure</label>
      <span class="calc-value" id="tenureOut">5 years</span>
    </div>
    <input type="range" class="form-range" id="loanTenure" min="1" max="30" step="1" value="5">
  </div>
  <div class="row g-3 text-center result-row">
    <div class="col-sm-4">
      <div class="result-box main">
        <small>Monthly EMI</small>
        <strong id="emiOut">&#8377;0</strong>
      </div>
    </div>
    <div class="col-sm-4">
      <div class="result-box">
        <small>Total interest</small>
        <strong id="interestOut">&#8377;0</strong>
      </div>
    </div>
    <div class="col-sm-4">
      <div class="result-box">
        <small>Total payable</small>
        <strong id="totalOut">&#8377;0</strong>
      </div>
    </div>
  </div>
</div>
