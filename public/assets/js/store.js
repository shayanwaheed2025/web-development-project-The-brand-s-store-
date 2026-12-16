/* ============================================================================
   The Brand's Store — Storefront Interactive JS (jQuery + AJAX)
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

  function showToast(message, isSuccess = true) {
    const bg = isSuccess ? 'bg-dark text-white' : 'bg-danger text-white';
    const icon = isSuccess ? 'bi-check-circle-fill text-warning' : 'bi-exclamation-triangle-fill';
    const $toast = $(`
      <div class="toast align-items-center ${bg} border-0 shadow-lg mb-2" role="alert">
        <div class="d-flex">
          <div class="toast-body d-flex align-items-center gap-2">
            <i class="bi ${icon}"></i>
            <span></span>
          </div>
          <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
      </div>
    `);
    $toast.find('.toast-body span').text(message);
    $('#tbsToastContainer').append($toast);
    const bsToast = new bootstrap.Toast($toast[0], { delay: 3200 });
    bsToast.show();
    $toast.on('hidden.bs.toast', () => $toast.remove());
  }

  function updateCartBadges(count) {
    $('.js-cart-count').text(count);
  }

  // Quick Add to Cart from Product Cards
  $(document).on('click', '.js-quick-add-cart', function (e) {
    e.preventDefault();
    const $btn = $(this);
    const variantId = parseInt($btn.data('variant-id'), 10);
    if (!variantId) {
      showToast('Please select a size and color on the product page.', false);
      return;
    }

    const originalHtml = $btn.html();
    $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');

    $.post(baseUrl + 'cart/add', { variant_id: variantId, quantity: 1 })
      .done(function (res) {
        if (res.success) {
          updateCartBadges(res.summary.item_count);
          showToast(res.message, true);
        } else {
          showToast(res.message || 'Unable to add item.', false);
        }
      })
      .fail(function (xhr) {
        const msg = xhr.responseJSON?.message || 'Unable to add product to cart.';
        showToast(msg, false);
      })
      .always(function () {
        $btn.prop('disabled', false).html(originalHtml);
      });
  });

  // Cart Page AJAX Quantity Updates & Removal
  function renderCartSummaryUI(summary) {
    updateCartBadges(summary.item_count);

    const sym = $('meta[name="currency-symbol"]').attr('content') || '$';
    const fmt = (n) => sym + parseFloat(n).toFixed(2);

    $('#cartSubtotal').text(fmt(summary.subtotal));
    $('#cartShipping').text(summary.shipping_fee > 0 ? fmt(summary.shipping_fee) : 'Complimentary');
    $('#cartTotal').text(fmt(summary.final_total));

    if (summary.coupon_discount > 0) {
      $('#cartDiscountRow').removeClass('d-none');
      $('#cartDiscount').text('-' + fmt(summary.coupon_discount));
    } else {
      $('#cartDiscountRow').addClass('d-none');
    }

    if (summary.items.length === 0) {
      window.location.reload();
      return;
    }

    summary.items.forEach(function (item) {
      const $row = $(`.js-cart-row[data-cart-item-id="${item.cart_item_id}"]`);
      $row.find('.js-cart-qty-input').val(item.quantity);
      $row.find('.js-cart-line-total').text(fmt(item.line_total));
    });
  }

  $(document).on('click', '.js-qty-step', function () {
    const $btn = $(this);
    const $row = $btn.closest('.js-cart-row');
    const cartItemId = $row.data('cart-item-id');
    const $input = $row.find('.js-cart-qty-input');
    const delta = parseInt($btn.data('delta'), 10);
    const nextQty = Math.max(0, parseInt($input.val(), 10) + delta);

    $.post(baseUrl + 'cart/update', { cart_item_id: cartItemId, quantity: nextQty })
      .done(function (res) {
        if (res.success) {
          if (nextQty === 0) {
            $row.fadeOut(200, function () { $(this).remove(); });
          }
          renderCartSummaryUI(res.summary);
          showToast(res.message, true);
        }
      })
      .fail(function (xhr) {
        showToast(xhr.responseJSON?.message || 'Could not update quantity.', false);
      });
  });

  $(document).on('click', '.js-remove-cart-item', function () {
    const $row = $(this).closest('.js-cart-row');
    const cartItemId = $row.data('cart-item-id');

    $.post(baseUrl + 'cart/remove', { cart_item_id: cartItemId })
      .done(function (res) {
        if (res.success) {
          $row.fadeOut(200, function () {
            $(this).remove();
            renderCartSummaryUI(res.summary);
          });
          showToast(res.message, true);
        }
      })
      .fail(function () {
        showToast('Could not remove item.', false);
      });
  });

  // Coupon Apply via AJAX
  $('#couponForm').on('submit', function (e) {
    e.preventDefault();
    const code = $('#couponCodeInput').val();
    $.post(baseUrl + 'cart/apply-coupon', { coupon_code: code })
      .done(function (res) {
        renderCartSummaryUI(res.summary);
        showToast(res.message, true);
      })
      .fail(function (xhr) {
        showToast(xhr.responseJSON?.message || 'Invalid coupon code.', false);
      });
  });

  // Live AJAX Shop Filtering & Sorting
  function fetchFilteredShop(page = 1) {
    const $form = $('#shopFilterForm');
    if (!$form.length) return;

    const params = $form.serializeArray();
    params.push({ name: 'page', value: page });
    const queryStr = $.param(params);

    $('#shopProductGrid').css('opacity', '0.5');

    $.getJSON(baseUrl + 'shop?' + queryStr)
      .done(function (res) {
        if (res.success) {
          $('#shopProductGrid').html(res.html).css('opacity', '1');
          $('#shopTotalCount').text(res.total + ' product' + (res.total === 1 ? '' : 's'));
          if (window.history && window.history.replaceState) {
            window.history.replaceState({}, '', baseUrl + 'shop?' + queryStr);
          }
        }
      })
      .fail(function () {
        $('#shopProductGrid').css('opacity', '1');
      });
  }

  $(document).on('change', '#shopFilterForm select, #shopFilterForm input[type="checkbox"], #shopFilterForm input[type="radio"]', function () {
    fetchFilteredShop(1);
  });

  $('#shopFilterForm').on('submit', function (e) {
    e.preventDefault();
    fetchFilteredShop(1);
  });

  // AJAX Newsletter Subscription
  $('#newsletterForm').on('submit', function (e) {
    e.preventDefault();
    const $form = $(this);
    const email = $form.find('input[name="email"]').val();
    const $btn = $form.find('button[type="submit"]');
    $btn.prop('disabled', true);

    $.post(baseUrl + 'newsletter/subscribe', { email: email })
      .done(function (res) {
        showToast(res.message, true);
        $form[0].reset();
      })
      .fail(function (xhr) {
        showToast(xhr.responseJSON?.message || 'Subscription failed.', false);
      })
      .always(function () {
        $btn.prop('disabled', false);
      });
  });

  // Expose helper globally for inline Product Detail script
  window.TBSStore = { showToast, updateCartBadges, baseUrl };
})(jQuery);
