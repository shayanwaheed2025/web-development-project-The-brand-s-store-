/* ============================================================================
   The Brand's Store — Admin Console JS (Chart.js + AJAX)
   ============================================================================ */
(function ($) {
  'use strict';

  const csrfToken = $('meta[name="csrf-token"]').attr('content') || '';
  const baseUrl = ($('meta[name="base-url"]').attr('content') || '/').replace(/\/+$/, '') + '/';

  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': csrfToken,
      'X-Requested-With': 'XMLHttpRequest',
    },
  });

  // Mobile sidebar toggle
  $('#adminSidebarToggle').on('click', function () {
    $('#adminSidebar').toggleClass('show');
  });

  // Dashboard Interactive Charts
  let revenueChart = null;
  let ordersChart = null;
  let bestSellersChart = null;
  let categoryChart = null;

  function initDashboardCharts(data) {
    if (typeof Chart === 'undefined' || !$('#revenueTrendChart').length) return;

    const labels = data.timeSeries.map((r) => r.label);
    const revenues = data.timeSeries.map((r) => parseFloat(r.revenue));
    const orders = data.timeSeries.map((r) => parseInt(r.order_count, 10));

    if (revenueChart) revenueChart.destroy();
    revenueChart = new Chart(document.getElementById('revenueTrendChart'), {
      type: 'line',
      data: {
        labels: labels.length ? labels : ['No Orders Yet'],
        datasets: [{
          label: 'Revenue',
          data: revenues.length ? revenues : [0],
          borderColor: '#C59B5F',
          backgroundColor: 'rgba(197, 155, 95, 0.16)',
          fill: true,
          tension: 0.35,
          borderWidth: 2.5,
        }],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } },
      },
    });

    if (ordersChart) ordersChart.destroy();
    ordersChart = new Chart(document.getElementById('ordersTrendChart'), {
      type: 'bar',
      data: {
        labels: labels.length ? labels : ['No Orders Yet'],
        datasets: [{
          label: 'Orders',
          data: orders.length ? orders : [0],
          backgroundColor: '#141416',
          borderRadius: 4,
        }],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
      },
    });

    if (bestSellersChart) bestSellersChart.destroy();
    const bsLabels = data.bestSellers.map((r) => r.product_name.slice(0, 22));
    const bsUnits = data.bestSellers.map((r) => parseInt(r.units_sold, 10));
    bestSellersChart = new Chart(document.getElementById('bestSellersChart'), {
      type: 'bar',
      data: {
        labels: bsLabels.length ? bsLabels : ['No Sales'],
        datasets: [{
          label: 'Units Sold',
          data: bsUnits.length ? bsUnits : [0],
          backgroundColor: '#C59B5F',
          borderRadius: 4,
        }],
      },
      options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { x: { beginAtZero: true, ticks: { precision: 0 } } },
      },
    });

    if (categoryChart) categoryChart.destroy();
    const catLabels = data.categorySales.map((r) => r.category_name);
    const catRev = data.categorySales.map((r) => parseFloat(r.revenue));
    categoryChart = new Chart(document.getElementById('categorySalesChart'), {
      type: 'doughnut',
      data: {
        labels: catLabels.length ? catLabels : ['No Data'],
        datasets: [{
          data: catRev.length ? catRev : [1],
          backgroundColor: ['#141416', '#C59B5F', '#5C5852', '#8F7045', '#D6C5AE', '#3A3A40', '#A39B8F'],
        }],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom' } },
      },
    });
  }

  if (window.TBS_INITIAL_ANALYTICS) {
    initDashboardCharts(window.TBS_INITIAL_ANALYTICS);
  }

  // AJAX Period Switcher on Dashboard
  $(document).on('click', '.js-period-btn', function () {
    const $btn = $(this);
    const period = $btn.data('period');
    $('.js-period-btn').removeClass('btn-dark').addClass('btn-outline-dark');
    $btn.removeClass('btn-outline-dark').addClass('btn-dark');

    $.getJSON(baseUrl + 'admin/analytics/data?period=' + encodeURIComponent(period))
      .done(function (res) {
        if (res.success) {
          initDashboardCharts(res);
        }
      });
  });

  // Dynamic Variant Row Builder on Product Form
  $('#addVariantRowBtn').on('click', function () {
    const html = `
      <tr class="variant-row">
        <td>
          <input type="hidden" name="variant_id[]" value="0">
          <input type="text" name="variant_size[]" class="form-control form-control-sm" placeholder="M / 32" required>
        </td>
        <td><input type="text" name="variant_color[]" class="form-control form-control-sm" placeholder="Obsidian" required></td>
        <td><input type="color" name="variant_hex[]" class="form-control form-control-color form-control-sm" value="#141416"></td>
        <td><input type="number" name="variant_stock[]" class="form-control form-control-sm" value="10" min="0" required></td>
        <td class="text-end">
          <button type="button" class="btn btn-sm btn-outline-danger js-remove-new-variant"><i class="bi bi-trash"></i></button>
        </td>
      </tr>
    `;
    $('#variantsTableBody').append(html);
  });

  $(document).on('click', '.js-remove-new-variant', function () {
    $(this).closest('tr').remove();
  });
})(jQuery);
