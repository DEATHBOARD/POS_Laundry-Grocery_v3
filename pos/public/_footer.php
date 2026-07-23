<?php if($show_nav): ?>
      </div>
    </div>
  </div>
<?php else: ?>
  </div>
<?php endif; ?>
<script>
  document.addEventListener('keydown', (event) => {
    if (event.key === 'F1') {
      event.preventDefault();
      window.location.href = 'pos_sale.php';
    }
  });
</script>
<script>
  (function () {
    var toggleButtons = document.querySelectorAll('[data-sidebar-toggle]');
    if (!toggleButtons.length) return;
    var storageKey = 'pos.sidebar.collapsed';
    var collapsedClass = 'sidebar-collapsed';
    var memoryState = null;

    function safeGetState() {
      try {
        return localStorage.getItem(storageKey);
      } catch (e) {
        return memoryState;
      }
    }

    function safeSetState(value) {
      memoryState = value;
      try {
        localStorage.setItem(storageKey, value);
      } catch (e) {
        // Ignore storage write errors (private mode/restricted policy).
      }
    }

    function updateButtons(collapsed) {
      toggleButtons.forEach(function (btn) {
        btn.setAttribute('aria-pressed', collapsed ? 'true' : 'false');
        btn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
        var mode = btn.getAttribute('data-sidebar-toggle') || '';
        if (mode === 'fab') {
          btn.setAttribute('aria-label', 'Show sidebar');
        } else {
          btn.setAttribute('aria-label', collapsed ? 'Show sidebar' : 'Hide sidebar');
        }
        var icon = btn.querySelector('.bi');
        if (icon) {
          icon.classList.toggle('bi-layout-sidebar', collapsed);
          icon.classList.toggle('bi-layout-sidebar-inset-reverse', !collapsed);
        }
      });
    }

    function setState(collapsed) {
      document.body.classList.toggle(collapsedClass, collapsed);
      updateButtons(collapsed);
    }
    // Restore the user's desktop navigation preference between pages.
    setState(safeGetState() === '1');

    toggleButtons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var collapsed = !document.body.classList.contains(collapsedClass);
        setState(collapsed);
        safeSetState(collapsed ? '1' : '0');
      });
    });
  })();
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php if (!empty($show_expiry_popup) && !empty($expiry_popup_items)): ?>
<div class="modal fade" id="expiryAlertModal" tabindex="-1" aria-labelledby="expiryAlertModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-warning-subtle">
        <h5 class="modal-title" id="expiryAlertModalLabel">Expiry Alert (5 Days and Below)</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p class="mb-2">
          <strong><?= (int)$expiry_popup_total ?></strong> batch(es) are expired or will expire within 5 days.
        </p>
        <div class="table-responsive">
          <table class="table table-sm table-striped mb-0">
            <thead>
              <tr>
                <th>Product</th>
                <th>Batch</th>
                <th>Expiry Date</th>
                <th class="text-end">Qty</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($expiry_popup_items as $r): ?>
                <?php $d = (int)($r['days_to_expiry'] ?? 0); ?>
                <tr>
                  <td><?= htmlspecialchars($r['product_name']) ?></td>
                  <td><?= htmlspecialchars($r['batch_no'] ?? '-') ?></td>
                  <td><?= htmlspecialchars($r['expiry_date']) ?></td>
                  <td class="text-end"><?= number_format((float)$r['qty_on_hand'], 2) ?></td>
                  <td>
                    <?php if ($d < 0): ?>
                      <span class="badge bg-danger">Expired</span>
                    <?php elseif ($d === 0): ?>
                      <span class="badge bg-danger">Expires Today</span>
                    <?php else: ?>
                      <span class="badge bg-warning text-dark">In <?= $d ?> day(s)</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <div class="mt-2 small text-muted">Showing first 10 items. Check Reports > Expiry Report for full list.</div>
      </div>
      <div class="modal-footer">
        <a class="btn btn-outline-primary" href="reports.php">Open Expiry Report</a>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<script>
  window.addEventListener('load', function () {
    var modalEl = document.getElementById('expiryAlertModal');
    if (!modalEl || !window.bootstrap || !bootstrap.Modal) return;
    var modal = new bootstrap.Modal(modalEl);
    modal.show();
  });
</script>
<?php endif; ?>
<?php if (!empty($open_shift_popup) && is_array($open_shift_popup)): ?>
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1080;">
  <div id="openShiftToast" class="toast border-0 shadow-sm" role="status" aria-live="polite" aria-atomic="true" data-bs-delay="6000">
    <div class="toast-header bg-primary-subtle">
      <strong class="me-auto">Open Shift</strong>
      <small class="text-muted">Notice</small>
      <button type="button" class="btn-close ms-2 mb-1" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
    <div class="toast-body">
      <div class="mb-1">Opened at: <strong><?= htmlspecialchars((string)($open_shift_popup['opened_at'] ?? '-')) ?></strong></div>
      <div>Opening cash: <strong><?= number_format((float)($open_shift_popup['opening_cash'] ?? 0), 2) ?></strong></div>
      <div class="mt-2">
        <a class="btn btn-sm btn-outline-primary" href="shifts.php">Open Shifts Page</a>
      </div>
    </div>
  </div>
</div>
<script>
  window.addEventListener('load', function () {
    var toastEl = document.getElementById('openShiftToast');
    if (!toastEl || !window.bootstrap || !bootstrap.Toast) return;
    var toast = bootstrap.Toast.getOrCreateInstance(toastEl, { autohide: true, delay: 6000 });
    toast.show();
  });
</script>
<?php endif; ?>
<?php if (!empty($show_nav)): ?>
<div class="modal fade" id="logoutEodModal" tabindex="-1" aria-labelledby="logoutEodLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-warning-subtle">
        <h5 class="modal-title" id="logoutEodLabel">EOD Close-Out Before Logout</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <?php if (!empty($logout_eod_summary) && is_array($logout_eod_summary)): ?>
        <div class="mb-3">
          <div class="small fw-semibold">Today&apos;s EOD Snapshot</div>
          <div class="small text-muted"><?= htmlspecialchars((string)($logout_eod_summary['date'] ?? date('Y-m-d'))) ?> • <?= htmlspecialchars((string)($logout_eod_summary['scope'] ?? 'All cashiers')) ?></div>
          <div class="table-responsive mt-2">
            <table class="table table-sm mb-0">
              <tbody>
                <tr><td>Total transactions</td><td class="text-end"><?= number_format((float)($logout_eod_summary['total_txn'] ?? 0), 0) ?></td></tr>
                <tr><td>Paid transactions</td><td class="text-end"><?= number_format((float)($logout_eod_summary['paid_txn'] ?? 0), 0) ?></td></tr>
                <tr><td>Total sales</td><td class="text-end"><?= number_format((float)($logout_eod_summary['paid_sales'] ?? 0), 2) ?></td></tr>
                <tr><td>Actual cash</td><td class="text-end"><?= number_format((float)($logout_eod_summary['cash_total'] ?? 0), 2) ?></td></tr>
                <tr><td>Total</td><td class="text-end"><?= number_format((float)($logout_eod_summary['total_collected'] ?? 0), 2) ?></td></tr>
                <tr><td>Difference</td><td class="text-end"><?= number_format((float)($logout_eod_summary['difference'] ?? 0), 2) ?></td></tr>
                <tr><td>Other payments</td><td class="text-end"><?= number_format((float)($logout_eod_summary['other_total'] ?? 0), 2) ?></td></tr>
              </tbody>
            </table>
          </div>
          <div class="mt-3">
            <div class="small fw-semibold">Sales for Category</div>
            <div class="table-responsive mt-1">
              <table class="table table-sm mb-0">
                <tbody>
                  <?php if (!empty($logout_eod_summary['category_sales']) && is_array($logout_eod_summary['category_sales'])): ?>
                    <?php foreach ($logout_eod_summary['category_sales'] as $cat): ?>
                      <tr>
                        <td><?= htmlspecialchars((string)($cat['category_name'] ?? 'Uncategorized')) ?></td>
                        <td class="text-end"><?= number_format((float)($cat['amount'] ?? 0), 2) ?></td>
                      </tr>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <tr><td class="text-muted" colspan="2">No category sales data.</td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <?php endif; ?>
        <?php if (!empty($logout_open_shift) && is_array($logout_open_shift)): ?>
        <div class="mb-2" id="logoutOpenShiftTitle">You still have an open shift.</div>
        <div class="small text-muted" id="logoutOpenShiftBlock">
          Opened at: <span id="logoutShiftOpenedAt"><?= htmlspecialchars((string)($logout_open_shift['opened_at'] ?? '-')) ?></span><br>
          Closed at: <span id="logoutShiftClosedAt">-</span><br>
          Opening cash: <span id="logoutShiftOpeningCash"><?= number_format((float)($logout_open_shift['opening_cash'] ?? 0), 2) ?></span>
        </div>
        <hr>
        <?php endif; ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-outline-primary" id="logoutPrintBtn">Print</button>
        <button type="button" class="btn btn-danger" id="logoutConfirmBtn">Logout</button>
      </div>
    </div>
  </div>
</div>
<script>
  (function () {
    var logoutBtn = document.getElementById('logoutBtn');
    if (!logoutBtn) return;

    var modalEl = document.getElementById('logoutEodModal');
    var logoutConfirmBtn = document.getElementById('logoutConfirmBtn');
    var logoutPrintBtn = document.getElementById('logoutPrintBtn');
    var eodBody = modalEl ? modalEl.querySelector('.modal-body') : null;
    var currentUser = <?= json_encode((string)($_SESSION['username'] ?? '')) ?>;
    var csrfToken = <?= json_encode(function_exists('csrf_token') ? csrf_token() : '') ?>;
    var shiftOpenedEl = document.getElementById('logoutShiftOpenedAt');
    var shiftClosedEl = document.getElementById('logoutShiftClosedAt');
    var shiftOpeningCashEl = document.getElementById('logoutShiftOpeningCash');
    var openShiftTitleEl = document.getElementById('logoutOpenShiftTitle');

    function doLogout(logoutUrl) {
      window.location.href = logoutUrl;
    }

    function esc(v) {
      return String(v || '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;');
    }

    function collectRows(tableEl) {
      if (!tableEl) return [];
      var out = [];
      var rows = tableEl.querySelectorAll('tbody tr');
      rows.forEach(function (tr) {
        var tds = tr.querySelectorAll('td');
        if (tds.length < 2) return;
        out.push([tds[0].textContent.trim(), tds[1].textContent.trim()]);
      });
      return out;
    }

    function rowsToReceiptHtml(rows) {
      if (!rows || !rows.length) return '<div class="line"><span>-</span><span>0.00</span></div>';
      var html = '';
      rows.forEach(function (r) {
        html += '<div class="line"><span>' + esc(r[0]) + '</span><span>' + esc(r[1]) + '</span></div>';
      });
      return html;
    }

    function shiftRowsForPrint() {
      var openedAt = shiftOpenedEl ? shiftOpenedEl.textContent.trim() : '';
      var closedAt = shiftClosedEl ? shiftClosedEl.textContent.trim() : '';
      var openingCash = shiftOpeningCashEl ? shiftOpeningCashEl.textContent.trim() : '';
      var rows = [];
      if (openedAt) rows.push(['Shift opened', openedAt]);
      if (closedAt) rows.push(['Shift closed', closedAt]);
      if (openingCash) rows.push(['Opening cash', openingCash]);
      return rows;
    }

    function buildEodPrintHtml() {
      if (!eodBody) return '';
      var now = new Date();
      var printedDate = now.toLocaleDateString();
      var printedTime = now.toLocaleTimeString();
      var tables = eodBody.querySelectorAll('table');
      var summaryRows = tables.length > 0 ? collectRows(tables[0]) : '';
      var categoryRows = tables.length > 1 ? collectRows(tables[1]) : '';
      var shiftRows = shiftRowsForPrint();
      return (
        '<!doctype html><html><head><title>EOD Snapshot</title><style>' +
        '@page{size:80mm auto;margin:4mm;}' +
        'body{font-family:Consolas,Monaco,monospace;margin:0;color:#111;}' +
        '.receipt{width:72mm;margin:0 auto;font-size:12px;line-height:1.35;}' +
        '.center{text-align:center;}' +
        '.title{font-weight:700;font-size:14px;margin-bottom:4px;}' +
        '.muted{color:#444;font-size:11px;}' +
        '.hr{border-top:1px dashed #000;margin:8px 0;}' +
        '.section{margin-top:8px;}' +
        '.section-title{font-weight:700;margin-bottom:4px;}' +
        '.line{display:flex;justify-content:space-between;gap:8px;}' +
        '.line span:first-child{max-width:60%;word-break:break-word;}' +
        '.line span:last-child{text-align:right;white-space:nowrap;}' +
        '</style></head><body>' +
        '<div class="receipt">' +
        '<div class="center title">EOD CLOSE-OUT</div>' +
        '<div class="center muted">User: ' + esc(currentUser) + '</div>' +
        '<div class="center muted">Date: ' + esc(printedDate) + '  Time: ' + esc(printedTime) + '</div>' +
        '<div class="hr"></div>' +
        '<div class="section"><div class="section-title">SHIFT DETAILS</div>' + rowsToReceiptHtml(shiftRows) + '</div>' +
        '<div class="hr"></div>' +
        '<div class="section"><div class="section-title">TODAY SUMMARY</div>' + rowsToReceiptHtml(summaryRows) + '</div>' +
        '<div class="hr"></div>' +
        '<div class="section"><div class="section-title">SALES BY CATEGORY</div>' + rowsToReceiptHtml(categoryRows) + '</div>' +
        '<div class="hr"></div>' +
        '<div class="center muted">END OF REPORT</div>' +
        '</div>' +
        '</body></html>'
      );
    }

    function printEodSnapshot() {
      var html = buildEodPrintHtml();
      if (!html) return Promise.resolve();
      return new Promise(function (resolve) {
        var win = window.open('', '_blank', 'width=900,height=700');
        if (!win) {
          window.alert('Print window was blocked by browser. Please allow pop-ups and try again.');
          resolve();
          return;
        }
        win.document.open();
        win.document.write(html);
        win.document.close();
        win.onload = function () {
          win.focus();
          setTimeout(function () {
            win.print();
            resolve();
          }, 150);
        };
      });
    }

    function closeOpenShiftForEodPrint() {
      if (!shiftOpenedEl || !csrfToken) {
        return Promise.resolve({ ok: true, skipped: true });
      }
      var body = new URLSearchParams();
      body.append('csrf', csrfToken);
      return fetch('shift_close_eod.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
          'X-Requested-With': 'XMLHttpRequest'
        },
        body: body.toString()
      })
      .then(function (resp) {
        return resp.json().catch(function () { return { ok: false, message: 'Invalid server response.' }; });
      })
      .then(function (data) {
        if (!data || !data.ok) {
          throw new Error((data && data.message) ? data.message : 'Failed to close shift.');
        }
        if (data.shift) {
          if (shiftOpenedEl && data.shift.opened_at) shiftOpenedEl.textContent = data.shift.opened_at;
          if (shiftClosedEl) shiftClosedEl.textContent = data.shift.closed_at || '-';
          if (shiftOpeningCashEl) shiftOpeningCashEl.textContent = Number(data.shift.opening_cash || 0).toFixed(2);
          if (openShiftTitleEl) openShiftTitleEl.textContent = 'Shift auto-closed for EOD print.';
        }
        return data;
      });
    }

    if (logoutPrintBtn) {
      logoutPrintBtn.addEventListener('click', function () {
        logoutPrintBtn.disabled = true;
        closeOpenShiftForEodPrint()
          .then(function () { return printEodSnapshot(); })
          .catch(function (err) {
            window.alert(err && err.message ? err.message : 'Unable to auto-close shift.');
          })
          .finally(function () {
            logoutPrintBtn.disabled = false;
          });
      });
    }

    logoutBtn.addEventListener('click', function (e) {
      e.preventDefault();
      var logoutUrl = logoutBtn.getAttribute('href') || 'logout.php';
      if (!modalEl || !window.bootstrap || !bootstrap.Modal) {
        doLogout(logoutUrl);
        return;
      }
      var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
      modal.show();
      if (logoutConfirmBtn) {
        logoutConfirmBtn.onclick = function () {
          modal.hide();
          doLogout(logoutUrl);
        };
      }
    });
  })();
</script>
<?php endif; ?>
</body>
</html>


