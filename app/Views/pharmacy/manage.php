<?= view('partial/header') ?>

<style>
  :root {
    --pharmacy-brand: #0284c7;
    --pharmacy-brand-dark: #0369a1;
    --pharmacy-accent: #38bdf8;
    --pharmacy-bg: #0a192f;
    --pharmacy-card-bg: #1e293b;
    --pharmacy-text: #f8fafc;
    --pharmacy-text-muted: #94a3b8;
    --pharmacy-border: #334155;
    --pharmacy-warning: #f39c12;
    --pharmacy-danger: #e74c3c;
    --pharmacy-success: #10b981;
  }

  .pharmacy-wrapper {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    margin-top: -15px;
    margin-bottom: 20px;
  }

  .pharmacy-header {
    background: linear-gradient(135deg, #0a192f 0%, #0f172a 100%);
    border-radius: 12px;
    padding: 18px 24px;
    margin-bottom: 22px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
    border: 1px solid var(--pharmacy-border);
  }

  .pharmacy-title {
    display: flex;
    align-items: center;
    gap: 15px;
    color: #ffffff;
    margin: 0;
  }

  .pharmacy-tabs {
    display: flex;
    gap: 10px;
  }

  .pharmacy-tab-btn {
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid var(--pharmacy-border);
    color: #cbd5e1;
    padding: 10px 20px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 700;
    font-size: 1rem;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .pharmacy-tab-btn:hover, .pharmacy-tab-btn.active {
    background: var(--pharmacy-brand);
    color: white;
    border-color: var(--pharmacy-brand);
    box-shadow: 0 3px 10px rgba(2, 132, 199, 0.45);
  }

  .pharmacy-card {
    background: #ffffff;
    border-radius: 12px;
    padding: 22px;
    border: 1px solid #cbd5e1;
    box-shadow: 0 4px 15px rgba(0,0,0,0.06);
    margin-bottom: 20px;
    font-size: 0.95rem;
  }

  .pos-grid {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 22px;
  }

  @media (max-width: 992px) {
    .pos-grid {
      grid-template-columns: 1fr;
    }
  }

  .med-item-card {
    border: 2px solid #cbd5e1;
    border-radius: 12px;
    padding: 16px 18px;
    background: #ffffff;
    transition: all 0.2s ease;
    cursor: pointer;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }

  .med-item-card:hover {
    border-color: var(--pharmacy-brand);
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(2, 132, 199, 0.15);
  }

  .med-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 16px;
    max-height: 600px;
    overflow-y: auto;
    padding-right: 5px;
  }

  .rx-badge {
    background: #fee2e2;
    color: #dc2626;
    font-size: 0.85rem;
    font-weight: 900;
    padding: 4px 10px;
    border-radius: 6px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .otc-badge {
    background: #dcfce7;
    color: #16a34a;
    font-size: 0.85rem;
    font-weight: 900;
    padding: 4px 10px;
    border-radius: 6px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .cart-panel {
    background: #ffffff;
    border: 1.5px solid #cbd5e1;
    border-radius: 12px;
    padding: 20px;
    display: flex;
    flex-direction: column;
    height: 100%;
    box-shadow: 0 4px 15px rgba(0,0,0,0.06);
    font-size: 0.95rem;
  }

  .cart-items-list {
    flex-grow: 1;
    max-height: 320px;
    overflow-y: auto;
    margin-bottom: 15px;
    border-bottom: 1.5px solid #e2e8f0;
    padding-bottom: 12px;
  }

  .cart-item-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;
    border-bottom: 1px dashed #e2e8f0;
  }

  .qty-btn {
    width: 30px;
    height: 30px;
    border-radius: 6px;
    border: 1px solid #cbd5e1;
    background: #f8fafc;
    font-weight: 900;
    font-size: 1.1rem;
    cursor: pointer;
    line-height: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.15s ease;
  }
  .qty-btn:hover {
    background: #e2e8f0;
  }

  .metric-card {
    background: #ffffff;
    border-radius: 10px;
    padding: 18px 24px;
    border: 1.5px solid #e2e8f0;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
  }
  .metric-title {
    font-size: 0.85rem;
    color: var(--pharmacy-text-muted);
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  .metric-value {
    font-size: 1.8rem;
    font-weight: 800;
    color: #1e293b;
    margin-top: 6px;
  }

  /* Printable Thermal Receipt Styling */
  @media print {
    body * {
      visibility: hidden;
    }
    #printable-receipt-modal, #printable-receipt-modal * {
      visibility: visible;
    }
    #printable-receipt-modal {
      position: absolute;
      left: 0;
      top: 0;
      width: 100%;
    }
    .no-print {
      display: none !important;
    }
  }
</style>

<div class="pharmacy-wrapper">
  <!-- Pharmacy Header -->
  <div class="pharmacy-header">
    <div class="pharmacy-title">
      <img src="<?= base_url('uploads/nexro_logo.png') ?>" alt="NexroPos Logo" style="height: 50px; border-radius: 8px; border: 2px solid rgba(255,255,255,0.25); box-shadow: 0 2px 8px rgba(0,0,0,0.3);">
      <div>
        <div style="font-weight: 900; font-size: 2.1rem; color: #ffffff; letter-spacing: 1px; text-transform: uppercase; line-height: 1.1;">
          NEXRO<span style="color: #38bdf8;">POS</span> <span style="font-size: 1.2rem; color: #38bdf8; font-weight: 800; text-transform: none; letter-spacing: 0;">| Pharmacy ERP</span>
        </div>
        <div style="font-size: 0.85rem; color: #cbd5e1; font-weight: 500; margin-top: 2px;">Powered by Nexro Lab • Smart POS & Scanner Suite</div>
      </div>
    </div>

    <!-- Active Shift Indicator -->
    <div id="shift-status-container"></div>

    <!-- Tabs -->
    <div class="pharmacy-tabs">
      <button class="pharmacy-tab-btn active" id="tab-btn-pos" onclick="switchPharmacyTab('pos')">
        <i class="glyphicon glyphicon-shopping-cart"></i> POS Terminal
      </button>
      <button class="pharmacy-tab-btn" id="tab-btn-inventory" onclick="switchPharmacyTab('inventory')">
        <i class="glyphicon glyphicon-align-justify"></i> Inventory
      </button>
      <button class="pharmacy-tab-btn" id="tab-btn-sales" onclick="switchPharmacyTab('sales')">
        <i class="glyphicon glyphicon-list-alt"></i> Sales History
      </button>
      <button class="pharmacy-tab-btn" id="tab-btn-analytics" onclick="switchPharmacyTab('analytics')">
        <i class="glyphicon glyphicon-stats"></i> Analytics & Audits
      </button>
    </div>
  </div>

  <!-- Tab 1: POS Terminal -->
  <div id="tab-content-pos">
    <div class="pos-grid">
      <!-- Left: Medicine Catalogue & USB Barcode Scanner Input -->
      <div class="pharmacy-card">
        <div style="display: flex; gap: 10px; margin-bottom: 15px;">
          <div style="flex-grow: 1; position: relative;">
            <input type="text" id="pos-search-input" class="form-control input-lg" placeholder="⚡ Scan Barcode/QR Code or type medicine..." onkeyup="filterMedicines()" autofocus>
          </div>
          <button class="btn btn-default" onclick="loadMedicines()"><i class="glyphicon glyphicon-refresh"></i> Refresh</button>
        </div>

        <div id="scan-alert-box" style="display:none; padding: 8px 12px; margin-bottom: 12px; border-radius: 6px; font-weight: bold;"></div>

        <div class="med-grid" id="pos-med-grid"></div>
      </div>

      <!-- Right: Cart & Checkout Panel -->
      <div class="cart-panel">
        <h4 style="margin-top:0; font-weight: 700; color: #1e293b; display: flex; justify-content: space-between;">
          <span><i class="glyphicon glyphicon-shopping-cart"></i> Sales Billing</span>
          <span class="badge" id="cart-item-count" style="background: var(--pharmacy-brand);">0 items</span>
        </h4>

        <!-- Cart List -->
        <div class="cart-items-list" id="cart-items-container">
          <div style="text-align: center; color: #94a3b8; padding: 40px 0;">
            <i class="glyphicon glyphicon-barcode" style="font-size: 2rem; margin-bottom: 10px;"></i>
            <div>No items in cart.<br>Scan barcode or select medicines.</div>
          </div>
        </div>

        <!-- Rx Prescription Inputs -->
        <div id="rx-fields-container" style="display: none; background: #fff1f2; border: 1px solid #fecdd3; border-radius: 6px; padding: 10px; margin-bottom: 15px;">
          <div style="font-weight: bold; color: #9f1239; font-size: 0.8rem; margin-bottom: 6px;">
            <i class="glyphicon glyphicon-exclamation-sign"></i> Prescription Required for Cart Items
          </div>
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 6px;">
            <input type="text" id="rx-doctor-name" class="form-control input-sm" placeholder="Doctor Name *">
            <input type="text" id="rx-number" class="form-control input-sm" placeholder="Prescription # *">
          </div>
        </div>

        <!-- Checkout Summary -->
        <div style="border-top: 2px solid #e2e8f0; padding-top: 10px; margin-top: auto;">
          <div style="display: flex; justify-content: space-between; margin-bottom: 6px;">
            <span style="color: #64748b;">Subtotal</span>
            <span style="font-weight: 600;" id="summary-subtotal">$0.00</span>
          </div>
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
            <span style="color: #64748b;">Discount ($)</span>
            <input type="number" id="summary-discount" value="0.00" step="0.5" min="0" class="form-control input-sm" style="width: 90px; text-align: right;" onchange="calculateCartTotals()">
          </div>
          <div style="display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 1.2rem; font-weight: 700; color: #0f172a;">
            <span>Total Payable</span>
            <span id="summary-total" style="color: var(--pharmacy-brand-dark);">$0.00</span>
          </div>

          <div style="margin-bottom: 12px;">
            <label style="font-size: 0.8rem; color: #64748b;">Payment Method</label>
            <select id="payment-method-select" class="form-control input-sm">
              <option value="Cash">Cash</option>
              <option value="Card">Credit / Debit Card</option>
              <option value="Mobile Payment">Mobile Payment</option>
            </select>
          </div>

          <button class="btn btn-block btn-success btn-lg" onclick="checkoutSale()" style="background: var(--pharmacy-brand); border-color: var(--pharmacy-brand); font-weight: 700;">
            <i class="glyphicon glyphicon-ok"></i> Complete Checkout & Auto-Receipt
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Tab 2: Inventory Manager -->
  <div id="tab-content-inventory" style="display: none;">
    <div class="pharmacy-card">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <h4 style="margin: 0; font-weight: 700;">Medicine Stock Register</h4>
        <button class="btn btn-primary" onclick="openMedicineModal()"><i class="glyphicon glyphicon-plus"></i> Add New Medicine</button>
      </div>

      <table class="table table-striped table-hover" id="inventory-table">
        <thead>
          <tr>
            <th>SKU / Barcode</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Cost</th>
            <th>Stock</th>
            <th>Rack</th>
            <th>Batch / Expiry</th>
            <th>Rx</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody id="inventory-table-body"></tbody>
      </table>
    </div>
  </div>

  <!-- Tab 3: Sales History -->
  <div id="tab-content-sales" style="display: none;">
    <div class="pharmacy-card">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <h4 style="margin: 0; font-weight: 700;">Completed Sales & Customer Receipts</h4>
        <button class="btn btn-default" onclick="loadSalesHistory()"><i class="glyphicon glyphicon-refresh"></i> Refresh</button>
      </div>

      <table class="table table-striped table-hover">
        <thead>
          <tr>
            <th>Invoice #</th>
            <th>Date & Time</th>
            <th>Doctor / Rx #</th>
            <th>Payment</th>
            <th>Discount</th>
            <th>Total Amount</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody id="sales-history-table-body"></tbody>
      </table>
    </div>
  </div>

  <!-- Tab 4: Analytics & Audits -->
  <div id="tab-content-analytics" style="display: none;">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 20px;">
      <div class="metric-card">
        <div class="metric-title">Total Medicines</div>
        <div class="metric-value" id="an-total-meds">0</div>
      </div>
      <div class="metric-card">
        <div class="metric-title">Stock Valuation</div>
        <div class="metric-value" id="an-stock-val" style="color: #2563eb;">$0.00</div>
      </div>
      <div class="metric-card">
        <div class="metric-title">Total Revenue</div>
        <div class="metric-value" id="an-total-rev" style="color: var(--pharmacy-brand);">$0.00</div>
      </div>
      <div class="metric-card">
        <div class="metric-title">Total Completed Sales</div>
        <div class="metric-value" id="an-total-sales" style="color: #16a34a;">0</div>
      </div>
      <div class="metric-card">
        <div class="metric-title">Low Stock Alerts</div>
        <div class="metric-value" id="an-low-stock" style="color: #dc2626;">0</div>
      </div>
    </div>

    <!-- Audit Logs Section -->
    <div class="pharmacy-card">
      <h4 style="margin: 0 0 15px 0; font-weight: 700;">System Audit Logs</h4>
      <table class="table table-striped table-condensed">
        <thead>
          <tr>
            <th>Timestamp</th>
            <th>Operator</th>
            <th>Action</th>
            <th>Entity</th>
            <th>Details</th>
          </tr>
        </thead>
        <tbody id="audit-logs-table-body"></tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal: Add/Edit Medicine -->
<div class="modal fade" id="medModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title" id="medModalTitle">Add New Medicine</h4>
      </div>
      <form id="medForm" onsubmit="saveMedicine(event)">
        <input type="hidden" id="med-id" name="id">
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6 form-group">
              <label>Medicine Name *</label>
              <input type="text" id="med-name" name="name" class="form-control" placeholder="e.g. Napa Extra 500mg" required>
            </div>
            <div class="col-md-6 form-group">
              <label>SKU / Barcode *</label>
              <input type="text" id="med-sku" name="sku" class="form-control" placeholder="Scanned or manual Barcode" required>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 form-group">
              <label>Category</label>
              <input type="text" id="med-category" name="category" class="form-control" placeholder="e.g. Analgesics">
            </div>
            <div class="col-md-6 form-group">
              <label>Manufacturer</label>
              <input type="text" id="med-manufacturer" name="manufacturer" class="form-control" placeholder="e.g. Beximco / Square">
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 form-group">
              <label>Selling Price ($) *</label>
              <input type="number" step="0.01" id="med-price" name="price" class="form-control" placeholder="e.g. 5.00" required>
            </div>
            <div class="col-md-6 form-group">
              <label>Cost Price ($)</label>
              <input type="number" step="0.01" id="med-cost" name="cost_price" class="form-control" placeholder="e.g. 2.50">
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 form-group">
              <label>Stock Quantity *</label>
              <input type="number" id="med-stock" name="stock" class="form-control" placeholder="e.g. 100" required>
            </div>
            <div class="col-md-6 form-group">
              <label>Min Reorder Stock</label>
              <input type="number" id="med-min-stock" name="min_stock" class="form-control" value="10">
            </div>
          </div>
          <div class="row">
            <div class="col-md-4 form-group">
              <label>Rack Location</label>
              <input type="text" id="med-rack" name="rack_location" class="form-control" placeholder="Rack A-1">
            </div>
            <div class="col-md-4 form-group">
              <label>Batch #</label>
              <input type="text" id="med-batch" name="batch_number" class="form-control" placeholder="BATCH123">
            </div>
            <div class="col-md-4 form-group">
              <label>Expiry Date</label>
              <input type="date" id="med-expiry" name="expiry_date" class="form-control">
            </div>
          </div>
          <div class="checkbox">
            <label>
              <input type="checkbox" id="med-rx" name="prescription_required" value="1">
              Prescription Required (Rx Only)
            </label>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary"><i class="glyphicon glyphicon-floppy-disk"></i> Save to Database</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal: Printable Invoice Receipt -->
<div class="modal fade" id="receiptModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content" id="printable-receipt-modal">
      <div class="modal-header no-print">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"><i class="glyphicon glyphicon-print"></i> Customer Receipt Issued</h4>
      </div>
      <div class="modal-body" style="padding: 20px 30px; font-family: monospace; font-size: 0.9rem;">
        <div style="text-align: center; margin-bottom: 15px;">
          <img src="<?= base_url('uploads/nexro_logo.png') ?>" alt="NexroPos Logo" style="height: 38px; margin-bottom: 4px;">
          <h3 style="margin: 0; font-weight: bold; color: #0a192f;">NexroPos</h3>
          <div style="font-weight: 600; color: #475569;">Official Customer Sales Invoice</div>
          <div style="font-size: 0.8rem; color: #64748b;" id="receipt-date"></div>
        </div>

        <div style="border-top: 1px dashed #000; border-bottom: 1px dashed #000; padding: 8px 0; margin-bottom: 12px;">
          <div>Invoice #: <b id="receipt-inv-num"></b></div>
          <div>Payment Method: <span id="receipt-payment"></span></div>
          <div id="receipt-rx-info" style="display: none; color: #b91c1c;">Doctor / Rx #: <span id="receipt-rx-details"></span></div>
        </div>

        <table style="width: 100%; border-collapse: collapse; margin-bottom: 15px;">
          <thead>
            <tr style="border-bottom: 1px solid #000; text-align: left;">
              <th>Item</th>
              <th style="text-align: center;">Qty</th>
              <th style="text-align: right;">Price</th>
              <th style="text-align: right;">Total</th>
            </tr>
          </thead>
          <tbody id="receipt-items-body"></tbody>
        </table>

        <div style="border-top: 1px dashed #000; padding-top: 8px; text-align: right;">
          <div>Subtotal: <span id="receipt-subtotal">$0.00</span></div>
          <div>Discount: <span id="receipt-discount">$0.00</span></div>
          <div style="font-size: 1.2rem; font-weight: bold; margin-top: 4px;">TOTAL: <span id="receipt-total">$0.00</span></div>
        </div>

        <div style="text-align: center; margin-top: 25px; font-size: 0.8rem;">
          Thank you for choosing MediCare Pharmacy!<br>Get well soon.
        </div>
      </div>
      <div class="modal-footer no-print">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" onclick="window.print()"><i class="glyphicon glyphicon-print"></i> Print Customer Receipt</button>
      </div>
    </div>
  </div>
</div>

<!-- JavaScript Engine -->
<script type="text/javascript">
var globalMedicines = [];
var cart = [];
var activeShift = null;

$(document).ready(function() {
  loadMedicines();
  loadShiftStatus();
  initUsbBarcodeScanner();
});

// USB Barcode & QR Code Scanner Engine
function initUsbBarcodeScanner() {
  $('#pos-search-input').on('keydown', function(e) {
    if (e.which === 13) { // Enter Key pressed by USB Scanner
      e.preventDefault();
      var scannedCode = $(this).val().trim();
      if (!scannedCode) return;

      // Exact match search by SKU / Barcode or Name
      var exactMed = globalMedicines.find(function(m) {
        return m.sku.toLowerCase() === scannedCode.toLowerCase() || m.name.toLowerCase() === scannedCode.toLowerCase();
      });

      if (exactMed) {
        addToCart(exactMed.id);
        playScanBeep();
        showScanToast("⚡ Scanned & Added: " + exactMed.name, "success");
        $(this).val('');
        filterMedicines();
      } else {
        playScanBeep(440);
        if (confirm("Barcode/SKU '" + scannedCode + "' not found in database!\nDo you want to add this medicine manually to the Database now?")) {
          openMedicineModalWithSku(scannedCode);
          $(this).val('');
          filterMedicines();
        }
      }
    }
  });
}

function playScanBeep(freq) {
  try {
    var ctx = new (window.AudioContext || window.webkitAudioContext)();
    var osc = ctx.createOscillator();
    var gain = ctx.createGain();
    osc.connect(gain);
    gain.connect(ctx.destination);
    osc.type = "sine";
    osc.frequency.value = freq || 880;
    gain.gain.setValueAtTime(0.1, ctx.currentTime);
    osc.start();
    osc.stop(ctx.currentTime + 0.12);
  } catch (e) {}
}

function showScanToast(msg, type) {
  var box = $('#scan-alert-box');
  box.css({
    'background': type === 'success' ? '#dcfce7' : '#fee2e2',
    'color': type === 'success' ? '#166534' : '#991b1b',
    'border': '1px solid ' + (type === 'success' ? '#86efac' : '#fca5a5')
  }).text(msg).slideDown(150);

  setTimeout(function() { box.slideUp(200); }, 3000);
}

function openMedicineModalWithSku(sku) {
  $('#medForm')[0].reset();
  $('#med-id').val('');
  $('#med-sku').val(sku);
  $('#medModalTitle').text('Add New Medicine (Scanned SKU: ' + sku + ')');
  $('#medModal').modal('show');
}

function switchPharmacyTab(tab) {
  $('.pharmacy-tab-btn').removeClass('active');
  $('#tab-btn-' + tab).addClass('active');

  $('#tab-content-pos').hide();
  $('#tab-content-inventory').hide();
  $('#tab-content-sales').hide();
  $('#tab-content-analytics').hide();

  $('#tab-content-' + tab).show();

  if (tab === 'sales') {
    loadSalesHistory();
  } else if (tab === 'analytics') {
    loadAnalytics();
    loadAuditLogs();
  }
}

function loadMedicines() {
  $.get("<?= site_url('pharmacy/medicines') ?>", function(res) {
    if (res.success) {
      globalMedicines = res.medicines;
      renderPosGrid(globalMedicines);
      renderInventoryTable(globalMedicines);
    }
  });
}

function renderPosGrid(meds) {
  var html = '';
  meds.forEach(function(m) {
    var rxBadge = m.prescription_required == 1 ? '<span class="rx-badge">Rx</span>' : '<span class="otc-badge">OTC</span>';
    html += '<div class="med-item-card" onclick="addToCart(' + m.id + ')">';
    html += '  <div>';
    html += '    <div style="display:flex; justify-content:space-between; align-items:start; gap:8px;">';
    html += '      <strong style="font-size:1.3rem; color:#0f172a; font-weight:900; line-height:1.25;">' + m.name + '</strong>';
    html += '      ' + rxBadge;
    html += '    </div>';
    html += '    <div style="font-size:0.95rem; color:#475569; font-weight:600; margin-top:6px;">SKU: ' + m.sku + ' | Rack: ' + (m.rack_location || 'N/A') + '</div>';
    html += '  </div>';
    html += '  <div style="display:flex; justify-content:space-between; align-items:center; margin-top:14px;">';
    html += '    <span style="font-weight:900; color:var(--pharmacy-brand-dark); font-size:1.45rem;">$' + parseFloat(m.price).toFixed(2) + '</span>';
    html += '    <span style="font-size:0.95rem; font-weight:800; color:' + (m.stock <= m.min_stock ? '#dc2626' : '#16a34a') + ';">Stock: ' + m.stock + '</span>';
    html += '  </div>';
    html += '</div>';
  });
  $('#pos-med-grid').html(html);
}

function filterMedicines() {
  var term = $('#pos-search-input').val().toLowerCase();
  var filtered = globalMedicines.filter(function(m) {
    return m.name.toLowerCase().includes(term) || m.sku.toLowerCase().includes(term) || (m.category && m.category.toLowerCase().includes(term));
  });
  renderPosGrid(filtered);
}

function addToCart(medId) {
  var med = globalMedicines.find(function(m) { return m.id == medId; });
  if (!med) return;

  if (med.stock <= 0) {
    alert("Medicine is out of stock!");
    return;
  }

  var existing = cart.find(function(c) { return c.id == medId; });
  if (existing) {
    if (existing.quantity >= med.stock) {
      alert("Cannot exceed available stock!");
      return;
    }
    existing.quantity += 1;
  } else {
    cart.push({
      id: med.id,
      name: med.name,
      price: parseFloat(med.price),
      prescription_required: med.prescription_required,
      batch_number: med.batch_number,
      quantity: 1
    });
  }

  renderCart();
}

function updateCartQty(medId, delta) {
  var item = cart.find(function(c) { return c.id == medId; });
  if (!item) return;

  item.quantity += delta;
  if (item.quantity <= 0) {
    cart = cart.filter(function(c) { return c.id != medId; });
  }
  renderCart();
}

function renderCart() {
  var container = $('#cart-items-container');
  if (cart.length === 0) {
    container.html('<div style="text-align: center; color: #94a3b8; padding: 40px 0;"><i class="glyphicon glyphicon-barcode" style="font-size: 2.2rem; margin-bottom: 10px;"></i><div style="font-size:1rem;">No items in cart.<br>Scan barcode or select medicines.</div></div>');
    $('#rx-fields-container').hide();
    $('#cart-item-count').text('0 items');
    calculateCartTotals();
    return;
  }

  var html = '';
  var hasRx = false;
  var count = 0;

  cart.forEach(function(item) {
    count += item.quantity;
    if (item.prescription_required == 1) hasRx = true;

    html += '<div class="cart-item-row">';
    html += '  <div style="flex-grow:1;">';
    html += '    <div style="font-weight:700; font-size:1rem; color:#0f172a;">' + item.name + '</div>';
    html += '    <div style="font-size:0.85rem; color:#475569; font-weight:600;">$' + item.price.toFixed(2) + ' x ' + item.quantity + '</div>';
    html += '  </div>';
    html += '  <div style="display:flex; align-items:center; gap:6px;">';
    html += '    <button class="qty-btn" onclick="updateCartQty(' + item.id + ', -1)">-</button>';
    html += '    <span style="font-weight:900; font-size:1.05rem; width:28px; text-align:center;">' + item.quantity + '</span>';
    html += '    <button class="qty-btn" onclick="updateCartQty(' + item.id + ', 1)">+</button>';
    html += '  </div>';
    html += '</div>';
  });

  container.html(html);
  $('#cart-item-count').text(count + ' items');

  if (hasRx) {
    $('#rx-fields-container').show();
  } else {
    $('#rx-fields-container').hide();
  }

  calculateCartTotals();
}

function calculateCartTotals() {
  var subtotal = 0;
  cart.forEach(function(c) { subtotal += c.price * c.quantity; });
  var discount = parseFloat($('#summary-discount').val()) || 0;
  var total = Math.max(0, subtotal - discount);

  $('#summary-subtotal').text('$' + subtotal.toFixed(2));
  $('#summary-total').text('$' + total.toFixed(2));
}

function checkoutSale() {
  if (cart.length === 0) {
    alert("Cart is empty!");
    return;
  }

  var hasRx = cart.some(function(c) { return c.prescription_required == 1; });
  if (hasRx) {
    var doctor = $('#rx-doctor-name').val();
    var rxNum  = $('#rx-number').val();
    if (!doctor || !rxNum) {
      alert("Please fill in Doctor Name and Prescription # for Rx medicines!");
      return;
    }
  }

  var postData = {
    cart: JSON.stringify(cart),
    discount: $('#summary-discount').val(),
    payment_method: $('#payment-method-select').val(),
    doctor_name: $('#rx-doctor-name').val(),
    prescription_number: $('#rx-number').val()
  };

  $.post("<?= site_url('pharmacy/processSale') ?>", postData, function(res) {
    if (res.success) {
      cart = [];
      renderCart();
      loadMedicines();
      loadShiftStatus();
      openReceiptModal(res.sale_id, true);
    } else {
      alert("Sale checkout failed: " + res.message);
    }
  });
}

function openReceiptModal(saleId, autoPrint) {
  $.get("<?= site_url('pharmacy/invoice') ?>/" + saleId, function(res) {
    if (res.success) {
      var s = res.sale;
      var items = res.items;

      $('#receipt-date').text(s.sale_time);
      $('#receipt-inv-num').text(s.invoice_number);
      $('#receipt-payment').text(s.payment_method);

      if (s.doctor_name || s.prescription_number) {
        $('#receipt-rx-info').show();
        $('#receipt-rx-details').text((s.doctor_name || 'Dr. N/A') + ' (Rx: ' + (s.prescription_number || 'N/A') + ')');
      } else {
        $('#receipt-rx-info').hide();
      }

      var html = '';
      items.forEach(function(i) {
        html += '<tr style="border-bottom: 1px solid #f1f5f9;">';
        html += '  <td>' + i.medicine_name + '</td>';
        html += '  <td style="text-align:center;">' + i.quantity + '</td>';
        html += '  <td style="text-align:right;">$' + parseFloat(i.unit_price).toFixed(2) + '</td>';
        html += '  <td style="text-align:right;">$' + parseFloat(i.total_price).toFixed(2) + '</td>';
        html += '</tr>';
      });

      $('#receipt-items-body').html(html);
      $('#receipt-subtotal').text('$' + parseFloat(s.subtotal).toFixed(2));
      $('#receipt-discount').text('$' + parseFloat(s.discount).toFixed(2));
      $('#receipt-total').text('$' + parseFloat(s.total_amount).toFixed(2));

      $('#receiptModal').modal('show');

      if (autoPrint) {
        setTimeout(function() { window.print(); }, 400);
      }
    }
  });
}

function loadSalesHistory() {
  $.get("<?= site_url('pharmacy/salesHistory') ?>", function(res) {
    if (res.success) {
      var tbody = $('#sales-history-table-body');
      var html = '';
      res.sales.forEach(function(s) {
        html += '<tr>';
        html += '  <td><code>' + s.invoice_number + '</code></td>';
        html += '  <td>' + s.sale_time + '</td>';
        html += '  <td>' + (s.doctor_name ? s.doctor_name + ' (' + s.prescription_number + ')' : '<span class="text-muted">N/A</span>') + '</td>';
        html += '  <td><span class="label label-info">' + s.payment_method + '</span></td>';
        html += '  <td>$' + parseFloat(s.discount).toFixed(2) + '</td>';
        html += '  <td><b style="color:var(--pharmacy-brand-dark);">$' + parseFloat(s.total_amount).toFixed(2) + '</b></td>';
        html += '  <td><button class="btn btn-xs btn-primary" onclick="openReceiptModal(' + s.id + ', false)"><i class="glyphicon glyphicon-print"></i> Receipt</button></td>';
        html += '</tr>';
      });
      tbody.html(html);
    }
  });
}

function loadAuditLogs() {
  $.get("<?= site_url('pharmacy/auditLogs') ?>", function(res) {
    if (res.success) {
      var tbody = $('#audit-logs-table-body');
      var html = '';
      res.logs.forEach(function(l) {
        html += '<tr>';
        html += '  <td><small>' + l.created_at + '</small></td>';
        html += '  <td><b>' + (l.username || 'System') + '</b></td>';
        html += '  <td><span class="label label-default">' + l.action + '</span></td>';
        html += '  <td>' + l.entity_type + '</td>';
        html += '  <td>' + (l.details || '-') + '</td>';
        html += '</tr>';
      });
      tbody.html(html);
    }
  });
}

function renderInventoryTable(meds) {
  var tbody = $('#inventory-table-body');
  var html = '';
  meds.forEach(function(m) {
    html += '<tr>';
    html += '  <td><code>' + m.sku + '</code></td>';
    html += '  <td><b>' + m.name + '</b></td>';
    html += '  <td><span class="label label-default">' + (m.category || 'General') + '</span></td>';
    html += '  <td>$' + parseFloat(m.price).toFixed(2) + '</td>';
    html += '  <td>$' + parseFloat(m.cost_price).toFixed(2) + '</td>';
    html += '  <td><b style="color:' + (m.stock <= m.min_stock ? '#dc2626' : '#16a34a') + ';">' + m.stock + '</b></td>';
    html += '  <td>' + (m.rack_location || '-') + '</td>';
    html += '  <td><small>' + (m.batch_number || '-') + '<br>' + (m.expiry_date || '-') + '</small></td>';
    html += '  <td>' + (m.prescription_required == 1 ? '<span class="rx-badge">Rx</span>' : '<span class="otc-badge">OTC</span>') + '</td>';
    html += '  <td>';
    html += '    <button class="btn btn-xs btn-default" onclick="editMedicine(' + m.id + ')"><i class="glyphicon glyphicon-edit"></i></button> ';
    html += '    <button class="btn btn-xs btn-danger" onclick="deleteMedicine(' + m.id + ')"><i class="glyphicon glyphicon-trash"></i></button>';
    html += '  </td>';
    html += '</tr>';
  });
  tbody.html(html);
}

function openMedicineModal() {
  $('#medForm')[0].reset();
  $('#med-id').val('');
  $('#medModalTitle').text('Add New Medicine');
  $('#medModal').modal('show');
}

function editMedicine(id) {
  var med = globalMedicines.find(function(m) { return m.id == id; });
  if (!med) return;

  $('#med-id').val(med.id);
  $('#med-name').val(med.name);
  $('#med-sku').val(med.sku);
  $('#med-category').val(med.category);
  $('#med-manufacturer').val(med.manufacturer);
  $('#med-price').val(med.price);
  $('#med-cost').val(med.cost_price);
  $('#med-stock').val(med.stock);
  $('#med-min-stock').val(med.min_stock);
  $('#med-rack').val(med.rack_location);
  $('#med-batch').val(med.batch_number);
  $('#med-expiry').val(med.expiry_date);
  $('#med-rx').prop('checked', med.prescription_required == 1);

  $('#medModalTitle').text('Edit Medicine: ' + med.name);
  $('#medModal').modal('show');
}

function saveMedicine(e) {
  e.preventDefault();
  var formData = $('#medForm').serialize();
  $.post("<?= site_url('pharmacy/saveMedicine') ?>", formData, function(res) {
    if (res.success) {
      $('#medModal').modal('hide');
      loadMedicines();
    }
  });
}

function deleteMedicine(id) {
  if (confirm("Are you sure you want to delete this medicine?")) {
    $.post("<?= site_url('pharmacy/deleteMedicine') ?>", { id: id }, function(res) {
      if (res.success) loadMedicines();
    });
  }
}

function loadShiftStatus() {
  $.get("<?= site_url('pharmacy/activeShift') ?>", function(res) {
    if (res.success && res.activeShift) {
      activeShift = res.activeShift;
      var html = '<div style="display:flex; align-items:center; gap:8px; background:rgba(255,255,255,0.08); padding:5px 12px; border-radius:20px; color:#fff; font-size:0.8rem;">';
      html += '  <span style="color:#2ecc71;">●</span> Active Shift (Float: $' + parseFloat(activeShift.start_float).toFixed(2) + ')';
      html += '  <button class="btn btn-xs btn-warning" onclick="openCloseShiftModal()">Close Shift</button>';
      html += '</div>';
      $('#shift-status-container').html(html);
    } else {
      activeShift = null;
      var html = '<button class="btn btn-sm btn-info" onclick="$(\'#startShiftModal\').modal(\'show\')"><i class="glyphicon glyphicon-time"></i> Open Shift</button>';
      $('#shift-status-container').html(html);
    }
  });
}

function startShift(e) {
  e.preventDefault();
  var val = $('#shift-float-input').val();
  $.post("<?= site_url('pharmacy/startShift') ?>", { start_float: val }, function(res) {
    if (res.success) {
      $('#startShiftModal').modal('hide');
      loadShiftStatus();
    }
  });
}

function openCloseShiftModal() {
  if (!activeShift) return;
  var floatVal = parseFloat(activeShift.start_float);
  var salesVal = parseFloat(activeShift.cash_sales);
  var expected = floatVal + salesVal;

  $('#shift-modal-float').text('$' + floatVal.toFixed(2));
  $('#shift-modal-sales').text('$' + salesVal.toFixed(2));
  $('#shift-modal-expected').text('$' + expected.toFixed(2));

  $('#closeShiftModal').modal('show');
}

function closeShift(e) {
  e.preventDefault();
  var counted = $('#shift-counted-input').val();
  $.post("<?= site_url('pharmacy/closeShift') ?>", { actual_closing: counted }, function(res) {
    if (res.success) {
      $('#closeShiftModal').modal('hide');
      var s = res.summary;
      var status = s.discrepancy === 0 ? "BALANCED" : (s.discrepancy < 0 ? "SHORTAGE: -$"+Math.abs(s.discrepancy).toFixed(2) : "SURPLUS: +$"+s.discrepancy.toFixed(2));
      alert("Shift Closed & Reconciled!\nStatus: " + status + "\nExpected: $" + s.expected_closing.toFixed(2) + "\nCounted: $" + s.actual_closing.toFixed(2));
      loadShiftStatus();
    }
  });
}

function loadAnalytics() {
  $.get("<?= site_url('pharmacy/analytics') ?>", function(res) {
    if (res.success) {
      $('#an-total-meds').text(res.totalMedicines);
      $('#an-stock-val').text('$' + res.totalValue.toFixed(2));
      $('#an-total-rev').text('$' + res.totalRevenue.toFixed(2));
      $('#an-total-sales').text(res.totalSales);
      $('#an-low-stock').text(res.lowStockCount);
      $('#an-expiring').text(res.expiringCount);
    }
  });
}
</script>

<?= view('partial/footer') ?>
