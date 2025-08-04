'use strict';
(function ($) {
  /**
   * Reset selecting car from my garage form
   */
	
  function reset_selecting_car_from_my_garage_form() {
    const selectCarFromMyGarageValue = $('#select-car-from-my-garage-value');

    selectCarFromMyGarageValue.val('').trigger('change');

    if (
      selectCarFromMyGarageValue.siblings('.select2').hasClass('select-error')
    ) {
      selectCarFromMyGarageValue
        .siblings('.select2')
        .removeClass('select-error');
    }

    const contactDetailsInput = $(
      '#step-two-in-select-car-from-my-garage input'
    );

    if (contactDetailsInput.hasClass('form-error')) {
      contactDetailsInput.removeClass('form-error');
    }

    $(
      '#step-two-in-select-car-from-my-garage .contact-details-in-select-car-from-my-garage input, #step-two-in-select-car-from-my-garage .contact-details-in-select-car-from-my-garage textarea'
    ).val('');

    if (!$('#select-car-from-my-garage-action #loading').hasClass('hidden')) {
      $('$select-car-from-my-garage-action $loading').addClass('hidden');
    }

    if (!$('#select-car-from-my-garage-message').hasClass('hidden')) {
      $('#select-car-from-my-garage-message').addClass('hidden');
    }

    if (!$('#select-car-from-my-garage-box').hasClass('hidden')) {
      $('#select-car-from-my-garage-box').addClass('hidden');
    }

    if ($('#select-car-from-my-garage-action .pull-left').hasClass('hidden')) {
      $('#select-car-from-my-garage-action .pull-left').removeClass('hidden');
    }

    if ($('#select-car-from-my-garage-box-step-one').hasClass('d-none')) {
      $('#select-car-from-my-garage-box-step-one').removeClass('d-none');
    }

    if (!$('#select-car-from-my-garage-box-step-two').hasClass('d-none')) {
      $('#select-car-from-my-garage-box-step-two').addClass('d-none');
    }

    $('#trade-offer-function-selection-box').show();
  }

  /**
   * Reset entering my car details form
   */
  function reset_entering_my_car_details_form() {
    $('#enter-my-car-details-form')[0].reset();
    $('#enter-my-car-details-form option:selected')
      .removeAttr('selected')
      .trigger('change');

    const make = $('#step-one-in-enter-my-car-details [name^="make"]');
    const serie = $('#step-one-in-enter-my-car-details [name^="serie"]');
    const year = $('#step-one-in-enter-my-car-details [name^="ca-year"]');
    const mileage = $('#step-one-in-enter-my-car-details [name^="mileage"]');
    const fuel = $('#step-one-in-enter-my-car-details [name^="fuel"]');

    if (make.siblings('.select2').hasClass('select-error')) {
      make.siblings('.select2').removeClass('select-error');
    }

    if (serie.siblings('.select2').hasClass('select-error')) {
      serie.siblings('.select2').removeClass('select-error');
    }

    if (year.siblings('.select2').hasClass('select-error')) {
      year.siblings('.select2').removeClass('select-error');
    }

    if (mileage.hasClass('form-error')) {
      mileage.removeClass('form-error');
    }

    if (fuel.siblings('.select2').hasClass('select-error')) {
      fuel.siblings('.select2').removeClass('select-error');
    }

    if (!$('#enter-my-car-details-box').hasClass('hidden')) {
      $('#enter-my-car-details-box').addClass('hidden');
    }

    if ($('#enter-my-car-details-box-step-one').hasClass('d-none')) {
      $('#enter-my-car-details-box-step-one').removeClass('d-none');
    }

    if (!$('#enter-my-car-details-box-step-two').hasClass('d-none')) {
      $('#enter-my-car-details-box-step-two').addClass('d-none');
    }

    if (!$('#enter-my-car-details-box-step-three').hasClass('d-none')) {
      $('#enter-my-car-details-box-step-three').addClass('d-none');
    }

    $('#trade-offer-function-selection-box').show();
  }

  /**
   * Reset all forms after clicking the trade offer button
   */
  $('.elementor-element-4728bdc a[href="#trade-in"]').on(
    'click',
    function (event) {
      event.preventDefault();

      reset_selecting_car_from_my_garage_form();
      reset_entering_my_car_details_form();
    }
  );

  /**
   * Go back to trade offer function selection box
   */
  $('.back-to-trade-offer-button').on('click', function (event) {
    event.preventDefault();

    $(this).each(function () {
      reset_selecting_car_from_my_garage_form();
      reset_entering_my_car_details_form();
    });
  });

  /**
   * Show selecting car from my garage box
   */
  $('#select-car-from-my-garage-button').on('click', function (event) {
    event.preventDefault();

    $('#trade-offer-function-selection-box').hide();
    $('#select-car-from-my-garage-box').removeClass('hidden');
    $(
      '#select-car-from-my-garage-box a[href=#step-one-in-select-car-from-my-garage]'
    ).trigger('click');
  });

  /**
   * Click button to step two in select car from my garage
   */
  $('#step-one-in-select-car-from-my-garage #step-two').on(
    'click',
    function (event) {
      event.preventDefault();

      const selectCarFromMyGarageValue = $('#select-car-from-my-garage-value');

      if (!selectCarFromMyGarageValue.val()) {
        if (
          !selectCarFromMyGarageValue
            .siblings('.select2')
            .hasClass('select-error')
        ) {
          selectCarFromMyGarageValue
            .siblings('.select2')
            .addClass('select-error');
        }

        return;
      }

      if (
        selectCarFromMyGarageValue.siblings('.select2').hasClass('select-error')
      ) {
        selectCarFromMyGarageValue
          .siblings('.select2')
          .removeClass('select-error');
      }

      $(
        '#select-car-from-my-garage-box a[href=#step-two-in-select-car-from-my-garage]'
      ).trigger('click');

      if (!$('#select-car-from-my-garage-box-step-one').hasClass('d-none')) {
        $('#select-car-from-my-garage-box-step-one').addClass('d-none');
      }

      if ($('#select-car-from-my-garage-box-step-two').hasClass('d-none')) {
        $('#select-car-from-my-garage-box-step-two').removeClass('d-none');
      }
    }
  );

  /**
   * Click back button to step on in select car from my garage
   */
  $('#step-two-in-select-car-from-my-garage .back-button').on(
    'click',
    function (event) {
      event.preventDefault();

      $(
        '#select-car-from-my-garage-box a[href=#step-one-in-select-car-from-my-garage]'
      ).trigger('click');
    }
  );

  /**
   * Click tab to step two in select car from my garage
   */
  $('a[href=#step-two-in-select-car-from-my-garage]').on(
    'click',
    function (event) {
      event.preventDefault();

      const selectCarFromMyGarageValue = $('#select-car-from-my-garage-value');

      if (!selectCarFromMyGarageValue.val()) {
        event.stopImmediatePropagation();

        if (
          !selectCarFromMyGarageValue
            .siblings('.select2')
            .hasClass('select-error')
        ) {
          selectCarFromMyGarageValue
            .siblings('.select2')
            .addClass('select-error');
        }

        return;
      }

      if (
        selectCarFromMyGarageValue.siblings('.select2').hasClass('select-error')
      ) {
        selectCarFromMyGarageValue
          .siblings('.select2')
          .removeClass('select-error');
      }
    }
  );

  /**
   * Show entering car box
   */
  $('#enter-my-car-details-button').on('click', function (event) {
    event.preventDefault();

    $('#trade-offer-function-selection-box').hide();
    $('#enter-my-car-details-box').removeClass('hidden');
    $(
      '#enter-my-car-details-box a[href=#step-one-in-enter-my-car-details]'
    ).trigger('click');
  });

  /**
   * Click button to step two in entering my car details
   */
  $('#step-one-in-enter-my-car-details #step-two').on(
    'click',
    function (event) {
      event.preventDefault();

      const make = $('#step-one-in-enter-my-car-details [name^="make"]');
      const serie = $('#step-one-in-enter-my-car-details [name^="serie"]');
      const year = $('#step-one-in-enter-my-car-details [name^="ca-year"]');
      const mileage = $('#step-one-in-enter-my-car-details [name^="mileage"]');
      const fuel = $('#step-one-in-enter-my-car-details [name^="fuel"]');

      if (!make.val()) {
        if (!make.siblings('.select2').hasClass('select-error')) {
          make.siblings('.select2').addClass('select-error');
        }
      } else {
        if (make.siblings('.select2').hasClass('select-error')) {
          make.siblings('.select2').removeClass('select-error');
        }
      }

      if (!serie.val()) {
        if (!serie.siblings('.select2').hasClass('select-error')) {
          serie.siblings('.select2').addClass('select-error');
        }
      } else {
        if (serie.siblings('.select2').hasClass('select-error')) {
          serie.siblings('.select2').removeClass('select-error');
        }
      }

      if (!year.val()) {
        if (!year.siblings('.select2').hasClass('select-error')) {
          year.siblings('.select2').addClass('select-error');
        }
      } else {
        if (year.siblings('.select2').hasClass('select-error')) {
          year.siblings('.select2').removeClass('select-error');
        }
      }

      if (!mileage.val()) {
        if (!mileage.hasClass('form-error')) {
          mileage.addClass('form-error');
        }
      } else {
        if (mileage.hasClass('form-error')) {
          mileage.removeClass('form-error');
        }
      }

      if (!fuel.val()) {
        if (!fuel.siblings('.select2').hasClass('select-error')) {
          fuel.siblings('.select2').addClass('select-error');
        }
      } else {
        if (fuel.siblings('.select2').hasClass('select-error')) {
          fuel.siblings('.select2').removeClass('select-error');
        }
      }

      if (
        !(
          make.val() &&
          serie.val() &&
          year.val() &&
          mileage.val() &&
          fuel.val()
        )
      ) {
        return;
      }

      $(
        '#enter-my-car-details-box a[href=#step-two-in-enter-my-car-details]'
      ).trigger('click');

      if (!$('#enter-my-car-details-box-step-one').hasClass('d-none')) {
        $('#enter-my-car-details-box-step-one').addClass('d-none');
      }

      if ($('#enter-my-car-details-box-step-two').hasClass('d-none')) {
        $('#enter-my-car-details-box-step-two').removeClass('d-none');
      }
    }
  );

  /**
   * Click back button to step one in entering my car details
   */
  $('#step-two-in-enter-my-car-details .back-button').on(
    'click',
    function (event) {
      event.preventDefault();

      $(
        '#enter-my-car-details-box a[href=#step-one-in-enter-my-car-details]'
      ).trigger('click');
    }
  );

  /**
   * Click tab to step two and three in entering my car details
   */
  $(
    'a[href=#step-two-in-enter-my-car-details], a[href=#step-three-in-enter-my-car-details]'
  ).on('click', function (event) {
    event.preventDefault();

    const make = $('#step-one-in-enter-my-car-details [name^="make"]');
    const serie = $('#step-one-in-enter-my-car-details [name^="serie"]');
    const year = $('#step-one-in-enter-my-car-details [name^="ca-year"]');
    const mileage = $('#step-one-in-enter-my-car-details [name^="mileage"]');
    const fuel = $('#step-one-in-enter-my-car-details [name^="fuel"]');

    if (!make.val()) {
      if (!make.siblings('.select2').hasClass('select-error')) {
        make.siblings('.select2').addClass('select-error');
      }
    } else {
      if (make.siblings('.select2').hasClass('select-error')) {
        make.siblings('.select2').removeClass('select-error');
      }
    }

    if (!serie.val()) {
      if (!serie.siblings('.select2').hasClass('select-error')) {
        serie.siblings('.select2').addClass('select-error');
      }
    } else {
      if (serie.siblings('.select2').hasClass('select-error')) {
        serie.siblings('.select2').removeClass('select-error');
      }
    }

    if (!year.val()) {
      if (!year.siblings('.select2').hasClass('select-error')) {
        year.siblings('.select2').addClass('select-error');
      }
    } else {
      if (year.siblings('.select2').hasClass('select-error')) {
        year.siblings('.select2').removeClass('select-error');
      }
    }

    if (!mileage.val()) {
      if (!mileage.hasClass('form-error')) {
        mileage.addClass('form-error');
      }
    } else {
      if (mileage.hasClass('form-error')) {
        mileage.removeClass('form-error');
      }
    }

    if (!fuel.val()) {
      if (!fuel.siblings('.select2').hasClass('select-error')) {
        fuel.siblings('.select2').addClass('select-error');
      }
    } else {
      if (fuel.siblings('.select2').hasClass('select-error')) {
        fuel.siblings('.select2').removeClass('select-error');
      }
    }

    if (
      !(make.val() && serie.val() && year.val() && mileage.val() && fuel.val())
    ) {
      event.stopImmediatePropagation();

      return;
    }
  });

  /**
   * Click button to step three in entering my car details
   */
  $('#step-two-in-enter-my-car-details #step-three').on(
    'click',
    function (event) {
      event.preventDefault();

      $(
        '#enter-my-car-details-box a[href=#step-three-in-enter-my-car-details]'
      ).trigger('click');

      if (!$('#enter-my-car-details-box-step-two').hasClass('d-none')) {
        $('#enter-my-car-details-box-step-two').addClass('d-none');
      }

      if ($('#enter-my-car-details-box-step-three').hasClass('d-none')) {
        $('#enter-my-car-details-box-step-three').removeClass('d-none');
      }
    }
  );

  /**
   * Click back button to step two in entering my car details
   */
  $('#step-three-in-enter-my-car-details .back-button').on(
    'click',
    function (event) {
      event.preventDefault();

      $(
        '#enter-my-car-details-box a[href=#step-two-in-enter-my-car-details]'
      ).trigger('click');
    }
  );

  // Send trade offer of select car from my garage function to advertiser
  $('#send-trade-offer-of-select-car-from-my-garage').on(
    'click',
    function (event) {
      event.preventDefault();

      const selectCarFromMyGarageValue = $('#select-car-from-my-garage-value');
      const firstName = $('input[name=car_from_my_garage_first_name]');
      const lastName = $('input[name=car_from_my_garage_last_name]');
      const emailAddress = $('input[name=car_from_my_garage_email]');
      const phoneNumber = $('input[name=car_from_my_garage_phone]');

      if (!selectCarFromMyGarageValue.val()) {
        if (
          !selectCarFromMyGarageValue
            .siblings('.select2')
            .hasClass('select-error')
        ) {
          selectCarFromMyGarageValue
            .siblings('.select2')
            .addClass('select-error');
        }
      } else {
        if (
          selectCarFromMyGarageValue
            .siblings('.select2')
            .hasClass('select-error')
        ) {
          selectCarFromMyGarageValue
            .siblings('.select2')
            .removeClass('select-error');
        }
      }

      if (!firstName.val()) {
        if (!firstName.hasClass('form-error')) {
          firstName.addClass('form-error');
        }
      } else {
        if (firstName.hasClass('form-error')) {
          firstName.removeClass('form-error');
        }
      }

      if (!lastName.val()) {
        if (!lastName.hasClass('form-error')) {
          lastName.addClass('form-error');
        }
      } else {
        if (lastName.hasClass('form-error')) {
          lastName.removeClass('form-error');
        }
      }

      if (!emailAddress.val()) {
        if (!emailAddress.hasClass('form-error')) {
          emailAddress.addClass('form-error');
        }
      } else {
        if (emailAddress.hasClass('form-error')) {
          emailAddress.removeClass('form-error');
        }
      }

      if (!phoneNumber.val()) {
        if (!phoneNumber.hasClass('form-error')) {
          phoneNumber.addClass('form-error');
        }
      } else {
        if (phoneNumber.hasClass('form-error')) {
          phoneNumber.removeClass('form-error');
        }
      }

      if (
        !(
          selectCarFromMyGarageValue.val() &&
          firstName.val() &&
          lastName.val() &&
          emailAddress.val() &&
          phoneNumber.val()
        )
      ) {
        return;
      }

      if (
        !$('#select-car-from-my-garage-action .pull-left').hasClass('hidden')
      ) {
        $('#select-car-from-my-garage-action .pull-left').addClass('hidden');
      }

      if ($('#select-car-from-my-garage-action #loading').hasClass('hidden')) {
        $('#select-car-from-my-garage-action #loading').removeClass('hidden');
      }

      $.ajax({
        url: ajaxurl,
        type: 'POST',
        dataType: 'json',
        context: this,
        data:
          $('#select-car-from-my-garage-form').serialize() +
          '&action=stm_ajax_send_trade_offer_to_advertiser&security=' +
          stm_security_nonce,
        success: function (data) {
          if (!$('#select-car-from-my-garage-box').hasClass('hidden')) {
            $('#select-car-from-my-garage-box').addClass('hidden');
          }

          if ($('#select-car-from-my-garage-message').hasClass('hidden')) {
            $('#select-car-from-my-garage-message').removeClass('hidden');
          }
        },
        error: function (error) {
          console.log(error);
        },
        complete: function () {
          if (
            !$('#select-car-from-my-garage-action #loading').hasClass('hidden')
          ) {
            $('#select-car-from-my-garage-action #loading').addClass('hidden');
          }
        },
      });
    }
  );

  // Allow only numbers
  $(document).ready(function () {
    $('input[type=number]').on('keypress', function (e) {
      if (String.fromCharCode(e.keyCode).match(/[^0-9]/g)) return false;
    });
  });

  // Change type of input field
  $(document).ready(function () {
    $(
      'input[name^="stm_f_s[mileage]"], input[name^="stm_f_s[battery-capacity]"], input[name^="stm_f_s[range]"], input[name^="stm_f_s[engine]"], input[name^="stm_f_s[performance]"], input[name^="mileage"], input[name^="engine"]'
    ).each(function (index, element) {
      $(element).get(0).type = 'text';
    });
  });

  // Thousand separator with space in price field
  $(document).ready(function () {
    $(
      'input[name^="stm_f_s[mileage]"], input[name^="stm_f_s[battery-capacity]"], input[name^="stm_f_s[range]"], input[name^="stm_f_s[engine]"], input[name^="stm_f_s[performance]"], input[name^="mileage"], input[name^="engine"], input[name^=stm_car_price], #stm_filter_min_price, #stm_filter_max_price'
    ).on('input', function (e) {
      $(this).val(
        $(this)
          .val()
          .replace(/\D/g, '')
          .replace(/\B(?=(\d{3})+(?!\d))/g, ' ')
      );
    });
  });

  $('select[name^="stm_for_car_replacement[make]"]').on('change', function (e) {
    e.preventDefault();

    $('select[name^="stm_for_car_replacement[serie]"]').prop(
      'disabled',
      $(this).find(':selected').val() ? false : true
    );
  });

  $(document).ready(function () {
    $('#profile-deletion').on('click', function (e) {
      if (confirm('Biztosan törölni szeretné a profilját?')) {
        const userId = $('#user-id').val();

        $.ajax({
          url: ajaxurl,
          type: 'POST',
          dataType: 'json',
          context: this,
          data: `id=${userId}&action=stmc_ajax_delete_profile&security=${stm_security_nonce}`,
          success: function () {
            window.location.href = '/bejelentkezes';
          },
          error: function (error) {
            console.log(error);
          },
        });
      }
    });
  });

  $(document).ready(function () {
    const urlQueryString = window.location.search;
    const urlParams = new URLSearchParams(urlQueryString);
    const paramFuel = urlParams.get('fuel');

    const batteryCapacity = $(
      '.search-filter-form .stm-filter_battery-capacity'
    );
    const range = $('.search-filter-form .stm-filter_range');

    if (paramFuel === 'elektromos') {
      $(batteryCapacity).css('display', 'block');
      $(range).css('display', 'block');
    }

    $('.stm-filter_fuel select[name^="fuel"]').on('change', function (e) {
      e.preventDefault();

      const value = $(this).val();

      if (value === 'elektromos') {
        $(batteryCapacity).css('display', 'block');
        $(range).css('display', 'block');
      } else {
        $(batteryCapacity).css('display', 'none');
        $(range).css('display', 'none');
      }
    });
  });

  $.fn.inputFilter = function (callback) {
    return this.on(
      'input keydown keyup mousedown mouseup select contextmenu drop focusout',
      function (e) {
        if (this.value.length >= 3 && callback(this.value)) {
          // Accepted value
          if (['keydown', 'mousedown', 'focusout'].indexOf(e.type) >= 0) {
            $(this).removeClass('form-error');
          }
          this.oldValue = this.value;
          this.oldSelectionStart = this.selectionStart;
          this.oldSelectionEnd = this.selectionEnd;
        } else if (this.hasOwnProperty('oldValue')) {
          // Rejected value - restore the previous one
          $(this).addClass('form-error');
          this.reportValidity();
          this.value = this.oldValue;
          this.setSelectionRange(this.oldSelectionStart, this.oldSelectionEnd);
        } else {
          // Rejected value - nothing to restore
          this.value = '+36';
        }
      }
    );
  };

  jQuery('input[name=stm_user_phone], input[name=stm_phone]').inputFilter(
    function (value) {
      return /^\+?\d{0,}$/.test(value); // Allow digits only, using a RegExp
    }
  );

  // $('.search-filter-form.v8-inventory-form .filter.filter-sidebar')
  //   .find("select[data-class='stm_select_overflowed']")
  //   .on('change', function () {
  //     let str;
  //     const sel = $(this);
  //     const selValue = sel.val();
  //     const selType = sel.attr('data-sel-type');
  //     const min = 'min_' + selType;
  //     const max = 'max_' + selType;

  //     if (selValue === null || selValue.length === 0) {
  //       $("input[name='" + min + "']").val('');
  //       $("input[name='" + max + "']").val('');
  //       return;
  //     }

  //     if (selValue.includes('<')) {
  //       str = selValue.replace('<', '').trim();
  //       $("input[name='" + min + "']").val('');
  //       $("input[name='" + max + "']").val(str);
  //     } else if (selValue.includes('-')) {
  //       const strSplit = selValue.split('-');
  //       $("input[name='" + min + "']").val(strSplit[0]);
  //       $("input[name='" + max + "']").val(strSplit[1]);
  //     } else {
  //       str = selValue.replace('>', '').trim();
  //       $("input[name='" + min + "']").val(str);
  //       $("input[name='" + max + "']").val('');
  //     }
  //   });

  jQuery(document).ready(function($) {
    // Immediate enable
    function enableSerieDropdown() {
      $('select[name^="serie"]').prop('disabled', false);
      $('select[name^="serie"]').siblings('.select2').removeClass('select2-container--disabled');
    }

    // Run immediately
    enableSerieDropdown();
    
    // Run after a delay to override other scripts
    setTimeout(enableSerieDropdown, 1000);
    
    // Keep checking and enabling every 500ms
    setInterval(enableSerieDropdown, 500);
    
    // Override the change event on make dropdown
    $('select[name^="make"]').off('change.serieDisabler').on('change.custom', function(e) {
      enableSerieDropdown();
    });
  });
})(jQuery);


//code by uh

$(window).on("load", function() {
    $('select:not(.qm-filter)').each(function() {
        $(this).remove();  // This will completely remove the element from the DOM
    });
});

$(window).on("load", function() {
    $('.stm-register-form input[type="submit"]').prop('disabled', false);
});

