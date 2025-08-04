if (typeof STMListings == 'undefined') {
  var STMListings = {};
}

(function ($) {
  'use strict';

  var ListingForm = (STMListings.ListingForm = function (form) {
    this.$form = $(form);
    this.formUser = $('.stm-form-checking-user');
    this.addCarToGarageButton = $('#add-listing-to-garage');
    this.featuredId = 0;
    this.post_id = 0;
    this.userFiles = { images: [], documents: [] };
    this.placeholder = 0;
    this.current_video_count = 1;
    this.imageSettings = [];
    this.documentSettings = [];
    this.allowedExtForImages = /(\.jpg|\.jpeg|\.png)$/i;
    // this.allowedExtForDocuments = /(\.jpg|\.jpeg|\.png|\.pdf)$/i; // Later
    this.allowedExtForDocuments = /(\.jpg|\.jpeg|\.png)$/i;
    this.orderImageChanged = false;
    this.orderDocumentChanged = false;
    this.progressWrap = '.add-a-car-progress';
    this.progress = null;
    this.bar_prefix = 'stm-progress-bar';
    this.percentage = 0;
    this.init();
  });

  ListingForm.prototype.init = function () {
    let _this = this,
      $body = $('body');

    _this.$loader = $('.stm-add-a-car-loader');
    _this.$message = $('.stm-add-a-car-message');

    _this.$form.on('submit', $.proxy(this.submit, this));
    _this.addCarToGarageButton.on('click', $.proxy(this.addCarToGarage, this));

    _this.$form.on(
      'change',
      'input[name^="stm_car_gallery_add"]',
      $.proxy(this.onImagePicked, this)
    );

    _this.$form.on(
      'change',
      'input[name^="stmc_car_document_add"]',
      $.proxy(this.onDocumentPicked, this)
    );

    $(document).on(
      'touchend click',
      '.stm-media-car-gallery .stm-placeholder .inner .stm-image-preview .fas',
      $.proxy(this.imageRemove, this)
    );

    $(document).on(
      'touchend click',
      '.stmc-media-car-document .stm-placeholder .inner .stm-image-preview .fas',
      $.proxy(this.documentRemove, this)
    );

    _this.progress = new Progress({
      get: function () {
        _this.percentage = (_this.percentage + Math.random() * 10) | 0;
        if (_this.percentage > 100) {
          _this.percentage = 100;
        }
        _this.progress.update(_this.percentage);
      },
      set: function (percentage) {
        jQuery('#add-a-car-progress')
          .css('width', percentage + '%')
          .text(percentage + '%');
      },
    });

    $body.on('click', '.stm-after-video', function () {
      _this.add_video_input($(this).closest('.stm-video-link-unit-wrap'), 2);
    });

    $body.on('input', '.stm-video-link-unit input[type="text"]', function () {
      if ($(this).val().length > 0) {
        if (_this.stmIsValidURL($(this).val())) {
          $(this)
            .closest('.stm-video-link-unit')
            .find('.stm-after-video')
            .addClass('active');
          _this.add_video_input(
            $(this).closest('.stm-video-link-unit-wrap'),
            1
          );
        }
      } else {
        $(this)
          .closest('.stm-video-link-unit')
          .find('.stm-after-video')
          .removeClass('active');
      }
    });

    $('.stm-seller-notes-phrases').on('click', function (e) {
      e.preventDefault();
      $('.stm_phrases').addClass('activated');
    });

    $('.stm_phrases .button').on('click', function (e) {
      e.preventDefault();
      let $string = [];

      $('.stm_phrases input[type="checkbox"]').each(function () {
        let $this = $(this);

        if ($this.is(':checked')) {
          $string.push($this.val());
        }
      });

      $string = $string.join(', ');

      let $textArea = $('.stm-phrases-unit textarea.wp-editor-area'),
        $textAreaCurrentVal = $textArea.val();

      tinymce.get('stm_seller_notes').setContent($textAreaCurrentVal + $string);
      $textAreaCurrentVal = $textAreaCurrentVal + ' ' + $string;
      $textArea.html($textAreaCurrentVal);

      $('.stm_phrases').removeClass('activated');
    });

    $('.stm_phrases .fas.fa-times').on('click', function (e) {
      e.preventDefault();

      $('.stm_phrases').removeClass('activated');
    });

    $('.stm-media-car-gallery .stm-placeholder').droppable({
      drop: $.proxy(this.onImageDropped, this),
    });

    $('.stmc-media-car-document .stm-placeholder').droppable({
      drop: $.proxy(this.onDocumentDropped, this),
    });

    let date_time_picker = $('.stm-years-datepicker');

    if (typeof $.datetimepicker === 'object' && date_time_picker.length) {
      date_time_picker.datetimepicker({
        timepicker: false,
        // format: 'd/m/Y',
        format: 'Y.m.d.',
        lang: stm_lang_code,
        closeOnDateSelect: true,
      });
    }

    if (typeof $.uniform === 'object') {
      let uniform_selectors =
        ':checkbox:not("#createaccount"), :radio:not(".input-radio")';

      $(uniform_selectors, $('.stm_add_car_form'))
        .not('#make_featured')
        .uniform({});
    }

    let historyPopup = $('.stm-history-popup'),
      historyPopupClass = 'stm-invisible';

    if (historyPopup.length) {
      let $stm_checked = '',
        $stm_handler = $(
          '.stm-form-1-quarter.stm_history input[name="stm_history_label"]'
        );

      $stm_handler.focus(function () {
        historyPopup.removeClass(historyPopupClass);
      });

      $('.button', historyPopup).click(function (e) {
        e.preventDefault();

        let $input = $('input[name=stm_chosen_history]:radio:checked');

        historyPopup.addClass(historyPopupClass);

        if ($input.length > 0) {
          $stm_checked = $input.val();
        }

        $stm_handler.val($stm_checked);
      });

      $('.fas.fa-times', historyPopup).click(function () {
        historyPopup.addClass(historyPopupClass);
      });
    }

    let passwordSelector = '.stm-show-password',
      stmPassword = $(passwordSelector);

    if (stmPassword.length) {
      $('.fas', stmPassword).mousedown(function () {
        let $this = $(this);

        $this.closest(passwordSelector).find('input').attr('type', 'text');
        $this.addClass('fa-eye').removeClass('fa-eye-slash');
      });

      $(document).mouseup(function () {
        stmPassword.find('input').attr('type', 'password');
        $('.fas', stmPassword).addClass('fa-eye-slash').removeClass('fa-eye');
      });

      $('body').on('touchstart', passwordSelector + '.fas', function () {
        let $this = $(this);

        $this.closest(passwordSelector).find('input').attr('type', 'text');
        $this.addClass('fa-eye').removeClass('fa-eye-slash');
      });
    }
  };

  ListingForm.prototype.stmIsValidURL = function (str) {
    let a = document.createElement('a');
    a.href = str;
    return a.host && a.host !== window.location.host;
  };

  ListingForm.prototype.add_video_input = function ($video_unit, stm_restrict) {
    let hasEmptyCount = 0,
      hasInputs = 0;

    $('.stm-video-units .stm-video-link-unit-wrap').each(function () {
      hasInputs++;

      if ($(this).find('input').val().length !== 0) {
        hasEmptyCount++;
      }
    });

    let $enable = hasInputs - hasEmptyCount;

    if ($enable < stm_restrict || hasInputs === 1) {
      this.current_video_count++;
      let $video_label = $video_unit.find('.video-label').text(),
        $new_item_string =
          '<div class="stm-video-link-unit-wrap">' +
          '<div class="heading-font">' +
          '<span class="video-label">' +
          $video_label +
          '</span>' +
          ' <span class="count">' +
          this.current_video_count +
          '</span>' +
          '</div> ' +
          '<div class="stm-video-link-unit"> ' +
          '<input type="text" name="stm_video[]"> ' +
          '<div class="stm-after-video"></div> ' +
          '</div> ' +
          '</div>';

      let new_item = $($new_item_string).hide();
      $('.stm-video-units').append(new_item);
      new_item.slideDown('fast');
    }
  };

  ListingForm.prototype.submit = function (e) {
    e.preventDefault();

    let _this = this;
    const loadType = $('input[name="btn-type"]').val();
    _this.$loader = $('#add-listing').find('.stm-add-a-car-loader.' + loadType);

    $.ajax({
      url: ajaxurl,
      type: 'POST',
      dataType: 'json',
      context: this,
      data: _this.submitData(),
      beforeSend: function () {
        _this.$loader.addClass('activated');
        _this.$message.slideUp();
      },
      success: _this.success,
    });
  };

  ListingForm.prototype.submitData = function () {
    var gdpr = '';

    if (
      typeof this.formUser.find('input[name="motors-gdpr-agree"]')[0] !==
      'undefined'
    ) {
      var gdprAgree = this.formUser.find('input[name="motors-gdpr-agree"]')[0]
        .checked
        ? 'agree'
        : 'not_agree';
      gdpr = '&motors-gdpr-agree=' + gdprAgree;
    }

    return (
      this.$form.serialize() +
      gdpr +
      '&action=stmc_ajax_add_a_car&security=' +
      stm_security_nonce
    );
  };

  ListingForm.prototype.addCarToGarage = function (e) {
    e.preventDefault();

    let _this = this;
    const loadType = $('input[name="btn-type"]').val();
    // _this.$loader = $('.stm-add-a-car-loader.' + loadType);
    _this.$loader = _this.addCarToGarageButton.find(
      '.stm-add-a-car-loader.' + loadType
    );

    _this.addCarToGarageButton
      .find('.stm-add-a-car-loader')
      .css('display', 'inline-block');

    $.ajax({
      url: ajaxurl,
      type: 'POST',
      dataType: 'json',
      context: _this,
      data: _this.addCarToGarageData(),
      beforeSend: function () {
        _this.$loader.addClass('activated');
        _this.$message.slideUp();
      },
      success: _this.success,
      complete: function () {
        _this.addCarToGarageButton
          .find('.stm-add-a-car-loader')
          .css('display', 'none');
      },
    });
  };

  ListingForm.prototype.addCarToGarageData = function () {
    var gdpr = '';

    if (
      typeof this.formUser.find('input[name="motors-gdpr-agree"]')[0] !==
      'undefined'
    ) {
      var gdprAgree = this.formUser.find('input[name="motors-gdpr-agree"]')[0]
        .checked
        ? 'agree'
        : 'not_agree';
      gdpr = '&motors-gdpr-agree=' + gdprAgree;
    }

    return (
      this.$form.serialize() +
      gdpr +
      '&add_car_to_garage=1' +
      '&action=stmc_ajax_add_a_car&security=' +
      stm_security_nonce
    );
  };

  ListingForm.prototype.success = function (data) {
    this.$loader.removeClass('activated');

    $('.stm-form-checking-user button[type="submit"]')
      .removeClass()
      .addClass('enabled');

    if (data.message) {
      this.$message.html(data.message).slideDown();
    }

    if (data.post_id) {
      this.$message.html(data.message).slideDown();
      this.$loader.addClass('activated');

      if (typeof this.userFiles.images !== 'undefined') {
        if (!this.orderImageChanged) {
          this.sortImages();
        }

        // this.uploadMedia.call(this, data);
      }

      if (typeof this.userFiles.documents !== 'undefined') {
        if (!this.orderDocumentChanged) {
          this.sortDocuments();
        }
      }

      if (
        typeof this.userFiles.images !== 'undefined' ||
        typeof this.userFiles.documents !== 'undefined'
      ) {
        this.uploadMedia.call(this, data);
      }
    } else {
      $(this.progressWrap).hide();
      this.progress.reset();
    }
  };

  ListingForm.prototype.makeThumbFromFile = function (imageFile) {
    return { url: URL.createObjectURL(imageFile) };
  };

  ListingForm.prototype.uploadImage = function (file, image, index) {
    var fd = new FormData(),
      _this = this;

    if (_this.$form.closest('.stm_edit_car_form').length) {
      fd.append('stm_edit', 'update');
      fd.append('post_id', _this.post_id);
    }

    let attachments = [];

    if (_this.userFiles.images.length) {
      attachments = _this.userFiles.images.map(function (item, mapIndex) {
        if (typeof item !== 'number') {
          return mapIndex;
        }

        return item;
      });
    }

    fd.append('action', 'stmc_ajax_add_a_car_images');
    fd.append('security', stm_security_nonce);
    fd.append('files[0]', file);
    fd.append('attachments', attachments);

    let ajax_settings = {
      xhr: function () {
        let xhr = $.ajaxSettings.xhr();

        xhr.upload.addEventListener(
          'progress',
          function (evt) {
            if (evt.lengthComputable) {
              const percentComplete = Math.ceil((evt.loaded / evt.total) * 100);
              //Do something with upload progress here

              _this.uploadImageProgress(image, percentComplete);
            }
          },
          false
        );

        return xhr;
      },
      target: '#stm_sell_a_car_form',
      type: 'POST',
      url: ajaxurl,
      data: fd,
      beforeSend: function () {
        _this.uploadImageProgress(image, 0, 'upload');
      },
      contentType: false,
      processData: false,
      context: this,
      cache: false,
    };

    let $ajax = $.ajax(ajax_settings);

    $ajax.always(function (response) {
      if (response.attachment) {
        _this.userFiles.images[index] = response.attachment.id;

        _this.uploadImageProgress(image, 0, 'rendering');

        let xmlHTTP = new XMLHttpRequest();

        xmlHTTP.open('GET', response.attachment.url, true);
        xmlHTTP.responseType = 'arraybuffer';
        xmlHTTP.onload = function () {
          image
            .css('background-image', 'url(' + this.responseURL + ')')
            .attr('data-media', response.attachment.id);

          $('.stm-media-car-gallery .stm-placeholder')
            .stop()
            .droppable({
              drop: $.proxy(_this.onImageDropped, _this),
              delay: 200,
            });

          $('button[type="submit"]', _this.formUser)
            .removeClass()
            .addClass('enabled');

          _this.uploadImageProgress(image, false, 'remove');
        };
        xmlHTTP.onprogress = function (e) {
          const percentComplete = Math.ceil((e.loaded / e.total) * 100);

          _this.uploadImageProgress(image, percentComplete);
        };

        xmlHTTP.send();
      } else {
        _this.uploadImageError(image, response.message, index);
      }
    });

    $ajax.fail(function () {
      _this.uploadImageError(image, 'error', index);

      $('button[type="submit"]', _this.formUser)
        .removeClass()
        .addClass('enabled');
    });
  };

  ListingForm.prototype.uploadDocument = function (file, document, index) {
    var fd = new FormData(),
      _this = this;

    if (_this.$form.closest('.stm_edit_car_form').length) {
      fd.append('stm_edit', 'update');
      fd.append('post_id', _this.post_id);
    }

    let attachments = [];

    if (_this.userFiles.documents.length) {
      attachments = _this.userFiles.documents.map(function (item, mapIndex) {
        if (typeof item !== 'number') {
          return mapIndex;
        }

        return item;
      });
    }

    fd.append('action', 'stmc_ajax_add_a_car_documents');
    fd.append('security', stm_security_nonce);
    fd.append('files[0]', file);
    fd.append('attachments', attachments);

    let ajax_settings = {
      xhr: function () {
        let xhr = $.ajaxSettings.xhr();

        xhr.upload.addEventListener(
          'progress',
          function (evt) {
            if (evt.lengthComputable) {
              const percentComplete = Math.ceil((evt.loaded / evt.total) * 100);
              //Do something with upload progress here

              _this.uploadDocumentProgress(document, percentComplete);
            }
          },
          false
        );

        return xhr;
      },
      target: '#stm_sell_a_car_form',
      type: 'POST',
      url: ajaxurl,
      data: fd,
      beforeSend: function () {
        _this.uploadDocumentProgress(document, 0, 'upload');
      },
      contentType: false,
      processData: false,
      context: this,
      cache: false,
    };

    let $ajax = $.ajax(ajax_settings);

    $ajax.always(function (response) {
      if (response.attachment) {
        _this.userFiles.documents[index] = response.attachment.id;

        _this.uploadDocumentProgress(document, 0, 'rendering');

        let xmlHTTP = new XMLHttpRequest();

        xmlHTTP.open('GET', response.attachment.url, true);
        xmlHTTP.responseType = 'arraybuffer';
        xmlHTTP.onload = function () {
          // Later
          // if (_this.allowedExtForDocuments.exec(file.name).includes('.pdf')) {
          //   document
          //     .css(
          //       'background-image',
          //       'url(' + _this.documentSettings.pdfIcon + ')'
          //     )
          //     .css('background-size', 'contain')
          //     .css('padding', '20px')
          //     .attr('data-media', response.attachment.id);
          // } else {
          document
            .css('background-image', 'url(' + this.responseURL + ')')
            .attr('data-media', response.attachment.id);
          // }

          $('.stmc-media-car-document .stm-placeholder')
            .stop()
            .droppable({
              drop: $.proxy(_this.onDocumentDropped, _this),
              delay: 200,
            });

          $('button[type="submit"]', _this.formUser)
            .removeClass()
            .addClass('enabled');

          _this.uploadDocumentProgress(document, false, 'remove');
        };
        xmlHTTP.onprogress = function (e) {
          const percentComplete = Math.ceil((e.loaded / e.total) * 100);

          _this.uploadDocumentProgress(document, percentComplete);
        };

        xmlHTTP.send();
      } else {
        _this.uploadDocumentError(document, response.message, index);
      }
    });

    $ajax.fail(function () {
      _this.uploadDocumentError(document, 'error', index);

      $('button[type="submit"]', _this.formUser)
        .removeClass()
        .addClass('enabled');
    });
  };

  ListingForm.prototype.resizeImage = function (file, image) {
    let _this = this;

    _this.uploadImageProgress(image, 0, 'optimization');

    return new Promise(function (resolve, reject) {
      // Load the image
      var reader = new FileReader();
      reader.onload = function (readerEvent) {
        var image = new Image();
        image.onload = function () {
          // Resize the image
          var canvas = document.createElement('canvas'),
            max_size_w = _this.imageSettings.cropping.width, // Max width
            max_size_h = _this.imageSettings.cropping.height, // Max height
            width = image.width,
            height = image.height;

          if (width > height) {
            if (width > max_size_w) {
              height *= max_size_w / width;
              width = max_size_w;
            }
          } else {
            if (height > max_size_h) {
              width *= max_size_h / height;
              height = max_size_h;
            }
          }

          canvas.width = width;
          canvas.height = height;
          canvas.getContext('2d').drawImage(image, 0, 0, width, height);
          let resizedImage = canvas.toDataURL('image/jpeg'),
            _blob = _this.dataURItoBlob(resizedImage),
            opt = {
              type: file.type,
              lastModifiedDate: file.lastModifiedDate,
            };

          file = new File([_blob], file.name, opt);
          // End resized the image
          resolve(file);
        };
        image.src = readerEvent.target.result;
      };
      reader.readAsDataURL(file);
    });
  };

  ListingForm.prototype.dataURItoBlob = function (dataURI) {
    // convert base64/URLEncoded data component to raw binary data held in a string
    let byteString;
    if (dataURI.split(',')[0].indexOf('base64') >= 0) {
      byteString = atob(dataURI.split(',')[1]);
    } else {
      byteString = unescape(dataURI.split(',')[1]);
    }
    // separate out the mime component
    let mimeString = dataURI.split(',')[0].split(':')[1].split(';')[0];
    // write the bytes of the string to a typed array
    let ia = new Uint8Array(byteString.length);
    for (var i = 0; i < byteString.length; i++) {
      ia[i] = byteString.charCodeAt(i);
    }
    return new Blob([ia], { type: mimeString });
  };

  ListingForm.prototype.uploadMedia = function (data) {
    var fd = new FormData();

    if (this.$form.closest('.stm_edit_car_form').length) {
      fd.append('stm_edit', 'update');
    }

    fd.append('action', 'stmc_ajax_add_a_car_media');
    fd.append('security', stm_security_nonce);
    fd.append('post_id', data.post_id);
    fd.append('redirect_type', data.redirect_type);

    $.each(this.userFiles.images, function (i, file) {
      if (typeof file !== undefined && typeof file === 'number') {
        fd.append('image_position_' + i, file);
      }
    });

    $.each(this.userFiles.documents, function (i, file) {
      if (typeof file !== undefined && typeof file === 'number') {
        fd.append('document_position_' + i, file);
      }
    });

    $.ajax({
      type: 'POST',
      url: ajaxurl,
      data: fd,
      contentType: false,
      processData: false,
      context: this,
      success: function (response) {
        var responseObj;

        //progressbar set 100%
        this.progress.finish();

        if (typeof response != 'object') {
          responseObj = JSON.parse(response);
        } else {
          responseObj = response;
        }

        if (responseObj.allowed_posts) {
          $('.stm-posts-available-number span').text(responseObj.allowed_posts);
        }

        this.$loader.removeClass('activated');

        if (responseObj.message) {
          this.$message.html(responseObj.message).slideDown();
        }

        if (responseObj.url) {
          window.location = responseObj.url;
        }
      },
    });
  };

  ListingForm.prototype.sortImages = function () {
    $('.stm-media-car-gallery .stm-placeholder').each(function () {
      $(this).trigger('blur');
      $(this).find('.inner').removeClass('active');
      $(this).find('.stm-image-preview').trigger('blur');
    });

    var _this = this;

    setTimeout(function () {
      var tmpArr = [];

      $('.stm-placeholder.stm-placeholder-generated').each(function (i, e) {
        /*Get old id*/
        var oldId = $(this).find('.stm-image-preview').attr('data-id');

        /*Set new ids to preview and to delete icon*/
        $(this).find('.stm-image-preview').attr('data-id', i);
        $(this).find('.stm-image-preview .fas').attr('data-id', i);

        if (typeof _this.userFiles.images[oldId] !== 'undefined') {
          tmpArr[i] = _this.userFiles.images[oldId];
        }
      });

      _this.featuredId = 0;
      _this.userFiles.images = tmpArr;
    }, 100);
  };

  ListingForm.prototype.sortDocuments = function () {
    $('.stmc-media-car-document .stm-placeholder').each(function () {
      $(this).trigger('blur');
      $(this).find('.inner').removeClass('active');
      $(this).find('.stm-image-preview').trigger('blur');
    });

    var _this = this;

    setTimeout(function () {
      var tmpArr = [];

      $('.stm-placeholder.stm-placeholder-generated').each(function (i, e) {
        /*Get old id*/
        var oldId = $(this).find('.stm-image-preview').attr('data-id');

        /*Set new ids to preview and to delete icon*/
        $(this).find('.stm-image-preview').attr('data-id', i);
        $(this).find('.stm-image-preview .fas').attr('data-id', i);

        if (typeof _this.userFiles.documents[oldId] !== 'undefined') {
          tmpArr[i] = _this.userFiles.documents[oldId];
        }
      });

      _this.featuredId = 0;
      _this.userFiles.documents = tmpArr;
    }, 100);
  };

  ListingForm.prototype.uploadImageProgress = function (
    image,
    percent,
    message = ''
  ) {
    let _this = this,
      _wrapper = image.find('.' + _this.bar_prefix + '__wrapper'),
      _percent = _wrapper.find('.' + _this.bar_prefix + '__percent'),
      _text = _wrapper.find('.' + _this.bar_prefix + '__text'),
      _bar = _wrapper.find('.' + _this.bar_prefix);

    if (false === percent) {
      _percent.hide();
      _bar.hide();
    } else {
      _percent.html(percent + '%');
    }

    if ('optimization' === message) {
      _text.html(_this.imageSettings.messages.optimizing_image);
    } else if ('upload' === message) {
      _text.html(_this.imageSettings.messages.wait_upload);
    } else if ('rendering' === message) {
      _text.html(_this.imageSettings.messages.rendering);
    } else if ('error' === message) {
      _text.html(_this.imageSettings.messages.ajax_error);
    } else if ('remove' === message) {
      _wrapper.remove();
    } else if (message) {
      _text.html(message);
    }
  };

  ListingForm.prototype.uploadDocumentProgress = function (
    document,
    percent,
    message = ''
  ) {
    let _this = this,
      _wrapper = document.find('.' + _this.bar_prefix + '__wrapper'),
      _percent = _wrapper.find('.' + _this.bar_prefix + '__percent'),
      _text = _wrapper.find('.' + _this.bar_prefix + '__text'),
      _bar = _wrapper.find('.' + _this.bar_prefix);

    if (false === percent) {
      _percent.hide();
      _bar.hide();
    } else {
      _percent.html(percent + '%');
    }

    if ('optimization' === message) {
      _text.html(_this.imageSettings.messages.optimizing_image);
    } else if ('upload' === message) {
      _text.html(_this.imageSettings.messages.wait_upload);
    } else if ('rendering' === message) {
      _text.html(_this.imageSettings.messages.rendering);
    } else if ('error' === message) {
      _text.html(_this.imageSettings.messages.ajax_error);
    } else if ('remove' === message) {
      _wrapper.remove();
    } else if (message) {
      _text.html(message);
    }
  };

  ListingForm.prototype.uploadImageError = function (image, message, index) {
    let _this = this;

    _this.uploadImageProgress(image, false, message);

    setTimeout(function () {
      delete _this.userFiles.images[index];
      _this.placeholder.remove();
    }, 3000);
  };

  ListingForm.prototype.uploadDocumentError = function (
    document,
    message,
    index
  ) {
    let _this = this;

    _this.uploadDocumentProgress(document, false, message);

    setTimeout(function () {
      delete _this.userFiles.documents[index];
      _this.placeholder.remove();
    }, 3000);
  };

  ListingForm.prototype.onImagePicked = function (event) {
    let _this = this,
      filesLength = _this.userFiles.images.length,
      inputFiles = event.target.files;

    inputFiles = Array.prototype.slice.call(inputFiles);

    // Temporary
    if (filesLength + inputFiles.length > 8) {
      alert('Sajnáljuk, csak 8 képet tölthet fel hirdetésenként.');

      return;
    }

    const diff =
      filesLength + inputFiles.length - _this.imageSettings.upload_limit.max;

    if (diff > 0) {
      for (let i = 1; i <= diff; i++) {
        inputFiles.splice(inputFiles.length - i, 1);
      }

      alert(_this.imageSettings.messages.limit);
    }

    $('button[type="submit"]', _this.formUser)
      .removeClass('enabled')
      .addClass('disabled');

    [].forEach.call(inputFiles, function (file) {
      _this.userFiles.images.push(file);

      let index = _this.userFiles.images.length - 1;

      $('.stm-media-car-gallery .stm-placeholder-native').before(
        '<div class="stm-placeholder stm-placeholder-generated"><div class="inner">' +
          '<div class="stm-image-preview" data-id="' +
          index +
          '">' +
          '<div class="' +
          _this.bar_prefix +
          '__wrapper">' +
          '<div class="' +
          _this.bar_prefix +
          '">' +
          '<span class="' +
          _this.bar_prefix +
          '__item"></span>' +
          '<span class="' +
          _this.bar_prefix +
          '__item"></span>' +
          '<span class="' +
          _this.bar_prefix +
          '__item"></span>' +
          '<span class="' +
          _this.bar_prefix +
          '__item"></span>' +
          '</div>' +
          '<span class="' +
          _this.bar_prefix +
          '__info">' +
          '<span class="' +
          _this.bar_prefix +
          '__text"></span>' +
          '<span class="' +
          _this.bar_prefix +
          '__percent">0%</span>' +
          '</span>' +
          '</div>' +
          '<i class="fas fa-times" data-id="' +
          index +
          '"></i>' +
          '</div></div>'
      );

      let image_preview = $(
        '.stm-media-car-gallery .stm-image-preview[data-id="' + index + '"]'
      );

      _this.placeholder = image_preview.parents('.stm-placeholder');

      if (!_this.allowedExtForImages.exec(file.name)) {
        delete _this.userFiles.images[index];
        _this.placeholder.remove();

        alert(_this.imageSettings.messages.format + ' ' + file.name);

        return;
      }

      if (file.size > _this.imageSettings.size) {
        delete _this.userFiles.images[index];
        _this.placeholder.remove();

        alert(_this.imageSettings.messages.large + ' ' + file.name);

        return;
      }

      if (typeof file === 'object') {
        if (_this.imageSettings.cropping.enable) {
          _this.resizeImage(file, image_preview).then(function (newFile) {
            file = newFile;

            _this.uploadImageProgress(image_preview, 100);
            _this.uploadImage(file, image_preview, index);
          });
        } else {
          _this.uploadImageProgress(image_preview, 100);
          _this.uploadImage(file, image_preview, index);
        }
      }
    });

    $('.stm_add_car_form input[type="file"]').val('');
  };

  ListingForm.prototype.onDocumentPicked = function (event) {
    let _this = this,
      filesLength = _this.userFiles.documents.length,
      inputFiles = event.target.files;

    inputFiles = Array.prototype.slice.call(inputFiles);

    // Temporary
    if (filesLength + inputFiles.length > 6) {
      alert('Sajnáljuk, csak 6 képet tölthet fel hirdetésenként.');

      return;
    }

    const diff =
      filesLength + inputFiles.length - _this.documentSettings.upload_limit.max;

    if (diff > 0) {
      for (let i = 1; i <= diff; i++) {
        inputFiles.splice(inputFiles.length - i, 1);
      }

      alert(_this.documentSettings.messages.limit);
    }

    $('button[type="submit"]', _this.formUser)
      .removeClass('enabled')
      .addClass('disabled');

    [].forEach.call(inputFiles, function (file) {
      _this.userFiles.documents.push(file);

      let index = _this.userFiles.documents.length - 1;

      $('.stmc-media-car-document .stm-placeholder-native').before(
        '<div class="stm-placeholder stm-placeholder-generated"><div class="inner">' +
          '<div class="stm-image-preview" data-id="' +
          index +
          '">' +
          '<div class="' +
          _this.bar_prefix +
          '__wrapper">' +
          '<div class="' +
          _this.bar_prefix +
          '">' +
          '<span class="' +
          _this.bar_prefix +
          '__item"></span>' +
          '<span class="' +
          _this.bar_prefix +
          '__item"></span>' +
          '<span class="' +
          _this.bar_prefix +
          '__item"></span>' +
          '<span class="' +
          _this.bar_prefix +
          '__item"></span>' +
          '</div>' +
          '<span class="' +
          _this.bar_prefix +
          '__info">' +
          '<span class="' +
          _this.bar_prefix +
          '__text"></span>' +
          '<span class="' +
          _this.bar_prefix +
          '__percent">0%</span>' +
          '</span>' +
          '</div>' +
          '<i class="fas fa-times" data-id="' +
          index +
          '"></i>' +
          '</div></div>'
      );

      let document_preview = $(
        '.stmc-media-car-document .stm-image-preview[data-id="' + index + '"]'
      );

      _this.placeholder = document_preview.parents('.stm-placeholder');

      if (!_this.allowedExtForDocuments.exec(file.name)) {
        delete _this.userFiles.documents[index];
        _this.placeholder.remove();

        alert(_this.documentSettings.messages.format + ' ' + file.name);

        return;
      }

      if (file.size > _this.documentSettings.size) {
        delete _this.userFiles.documents[index];
        _this.placeholder.remove();

        alert(_this.documentSettings.messages.large + ' ' + file.name);

        return;
      }

      if (typeof file === 'object') {
        if (_this.documentSettings.cropping.enable) {
          _this.resizeImage(file, document_preview).then(function (newFile) {
            file = newFile;

            _this.uploadDocumentProgress(document_preview, 100);
            _this.uploadDocument(file, document_preview, index);
          });
        } else {
          _this.uploadDocumentProgress(document_preview, 100);
          _this.uploadDocument(file, document_preview, index);
        }
      }
    });

    $('.stm_add_car_form input[type="file"]').val('');
  };

  ListingForm.prototype.onImageDropped = function (event, ui) {
    var dragFrom = ui.draggable.closest('.inner');
    var dragTo = $(event.target).find('.inner');
    var dragToPreview = dragTo.find('.stm-image-preview');

    if (
      ui.draggable.length > 0 &&
      dragToPreview.length > 0 &&
      dragTo.length > 0 &&
      dragFrom.length > 0
    ) {
      if (dragFrom[0] !== dragTo[0]) {
        ui.draggable.clone().appendTo(dragTo);
        dragToPreview.clone().appendTo(dragFrom);

        /*If placed in first pos*/
        if (dragTo.closest('.stm-placeholder').index() === 0) {
          $('.stm-media-car-main-input .stm-image-preview').remove();
          ui.draggable.clone().appendTo('.stm-media-car-main-input');
          this.featuredId = ui.draggable.data('id');
        }

        /*If moving from first place*/
        if (ui.draggable.closest('.stm-placeholder').index() === 0) {
          $('.stm-media-car-main-input .stm-image-preview').remove();
          dragToPreview.clone().appendTo('.stm-media-car-main-input');
          this.featuredId = dragToPreview.data('id');
        }

        ui.draggable.remove();
        dragToPreview.remove();

        this.sortImages();
        this.orderImageChanged = true;
      }
    }
  };

  ListingForm.prototype.onDocumentDropped = function (event, ui) {
    var dragFrom = ui.draggable.closest('.inner');
    var dragTo = $(event.target).find('.inner');
    var dragToPreview = dragTo.find('.stm-image-preview');

    if (
      ui.draggable.length > 0 &&
      dragToPreview.length > 0 &&
      dragTo.length > 0 &&
      dragFrom.length > 0
    ) {
      if (dragFrom[0] !== dragTo[0]) {
        ui.draggable.clone().appendTo(dragTo);
        dragToPreview.clone().appendTo(dragFrom);

        /*If placed in first pos*/
        if (dragTo.closest('.stm-placeholder').index() === 0) {
          $('.stm-media-car-main-input .stm-image-preview').remove();
          ui.draggable.clone().appendTo('.stm-media-car-main-input');
          this.featuredId = ui.draggable.data('id');
        }

        /*If moving from first place*/
        if (ui.draggable.closest('.stm-placeholder').index() === 0) {
          $('.stm-media-car-main-input .stm-image-preview').remove();
          dragToPreview.clone().appendTo('.stm-media-car-main-input');
          this.featuredId = dragToPreview.data('id');
        }

        ui.draggable.remove();
        dragToPreview.remove();

        this.sortDocuments();
        this.orderDocumentChanged = true;
      }
    }
  };

  ListingForm.prototype.imageRemove = function (event) {
    var stm_id = $(event.target).attr('data-id');

    delete this.userFiles.images[stm_id];

    $('.stm-placeholder .inner').removeClass('deleting');

    $(event.target).closest('.stm-placeholder').remove();

    this.sortImages();
  };

  ListingForm.prototype.documentRemove = function (event) {
    var stm_id = $(event.target).attr('data-id');

    delete this.userFiles.documents[stm_id];

    $('.stm-placeholder .inner').removeClass('deleting');

    $(event.target).closest('.stm-placeholder').remove();

    this.sortDocuments();
  };

  ListingForm.prototype.validateFields = function () {
    let hasRequired = false;

    this.$message.slideUp();

    this.$form
      .find('.stm-form-1-end-unit, .stm-form1-intro-unit')
      .find('select')
      .each(function () {
        $(this).data('select2').$container.removeClass('required_field');

        if (
          $(this).attr('required') &&
          $(this).find(':selected').val() === ''
        ) {
          $(this).data('select2').$container.addClass('required_field');
          hasRequired = true;
        }
      });

    this.$form
      .find('.stm-form-1-end-unit, .stm-form1-intro-unit, .stm-form-price-edit')
      .find('input')
      .each(function () {
        $(this).removeClass('required_field');

        if ($(this).attr('required') && $(this).val() === '') {
          $(this).addClass('required_field');
          hasRequired = true;
        }
      });

    if (hasRequired) {
      // this.$message.html( 'Please enter required fields' ).slideDown();
      this.$message.html('Kérjük, töltse ki a kötelező mezőket!').slideDown();
    }

    return hasRequired;
  };

  $(document).ready(function () {
    var $form = $('#stm_sell_a_car_form'),
      listingForm = new ListingForm($form);
    var currentSelect;

    //window.hasOwnProperty = window.hasOwnProperty || Object.prototype.hasOwnProperty;

    /*Sell a car*/
    if (typeof stmUserImageFilesLoaded !== 'undefined') {
      listingForm.userFiles.images = stmUserImageFilesLoaded;
    }

    if (typeof stmUserDocumentFilesLoaded !== 'undefined') {
      listingForm.userFiles.documents = stmUserDocumentFilesLoaded;
    }

    if (typeof stm_image_upload_settings !== 'undefined') {
      listingForm.imageSettings = stm_image_upload_settings;
    }

    if (typeof stm_document_upload_settings !== 'undefined') {
      listingForm.documentSettings = stm_document_upload_settings;
    }

    if (listingForm.$form.closest('.stm_edit_car_form').length) {
      listingForm.post_id = listingForm.$form
        .find('input[name="stm_current_car_id"]')
        .val();
    }

    $(document).on(
      'mouseenter touchstart',
      '.stm-media-car-gallery .stm-placeholder .inner .stm-image-preview .fas',
      function () {
        $(this).closest('.inner').addClass('deleting');
      }
    );

    $(document).on(
      'mouseleave touchend',
      '.stm-media-car-gallery .stm-placeholder .inner .stm-image-preview .fas',
      function () {
        $(this).closest('.inner').removeClass('deleting');
      }
    );

    $(document).on(
      'mouseenter touchstart',
      '.stmc-media-car-document .stm-placeholder .inner .stm-image-preview .fas',
      function () {
        $(this).closest('.inner').addClass('deleting');
      }
    );

    $(document).on(
      'mouseleave touchend',
      '.stmc-media-car-document .stm-placeholder .inner .stm-image-preview .fas',
      function () {
        $(this).closest('.inner').removeClass('deleting');
      }
    );

    /*Droppable*/
    $(document).on(
      'mouseenter touchstart',
      '.stm-media-car-gallery .stm-placeholder .inner .stm-image-preview',
      function () {
        $(this).draggable({
          revert: 'invalid',
          helper: 'clone',
        });
      }
    );

    $(document).on(
      'mouseenter touchstart',
      '.stmc-media-car-document .stm-placeholder .inner .stm-image-preview',
      function () {
        $(this).draggable({
          revert: 'invalid',
          helper: 'clone',
        });
      }
    );

    $(document).on(
      'mouseenter touchstart click',
      '.stm-media-car-gallery .stm-placeholder .inner',
      function () {
        $('.stm-media-car-gallery .stm-placeholder').each(function () {
          $(this).trigger('blur');
          $(this).find('.inner').removeClass('active');
          $(this).find('.stm-image-preview').trigger('blur');
        });

        $(this).addClass('active');
      }
    );

    $(document).on(
      'mouseenter touchstart click',
      '.stmc-media-car-document .stm-placeholder .inner',
      function () {
        $('.stmc-media-car-document .stm-placeholder').each(function () {
          $(this).trigger('blur');
          $(this).find('.inner').removeClass('active');
          $(this).find('.stm-image-preview').trigger('blur');
        });

        $(this).addClass('active');
      }
    );

    $('.stm-form-checking-user').on(
      'click',
      'button[type="submit"]',
      function (e) {
        e.preventDefault();

        if (listingForm.validateFields()) {
          return;
        }

        if (!$(this).hasClass('disabled')) {
          $(listingForm.progressWrap).show();
          listingForm.progress.start();

          var loadType = $(this).attr('data-load');
          $('input[name="btn-type"]').val(loadType);

          $(this).removeClass().addClass('disabled');
          $form.trigger('submit');
        }
      }
    );

    $('.stm-form-checking-user').on(
      'click',
      'button[id="add-listing-to-garage"]',
      function (e) {
        e.preventDefault();

        if (listingForm.validateFields()) {
          return;
        }

        if (!$(this).hasClass('disabled')) {
          $(listingForm.progressWrap).show();
          listingForm.progress.start();

          var loadType = $(this).attr('data-load');
          $('input[name="btn-type"]').val(loadType);

          $(this).removeClass().addClass('disabled');
          // $form.trigger('submit');
          $(this).trigger('click');
        }
      }
    );

    $('select:not(.hide)').on('select2:open', function () {
      currentSelect = $(this);
    });

    $('body').on('click', '.add-new-term', function (e) {
      var opt = $('.select2-search__field').val();
      var newOption = new Option(opt, opt, true, true);
      $(currentSelect).append(newOption).trigger('change');
      $('.select2-search--dropdown').removeClass('plus-added-emeht-mts');
      $('.add-new-term').remove();
      $(currentSelect).select2('close');
    });

    $('select[name^="stm_f_s[make]"]').on('change', function (e) {
      e.preventDefault();

      $('select[name^="stm_f_s[serie]"]').prop(
        'disabled',
        $(this).find(':selected').val() ? false : true
      );
    });

    $('select[name^="stm_for_car_replacement[make]"]').on(
      'change',
      function (e) {
        e.preventDefault();

        $('select[name^="stm_for_car_replacement[serie]"]').prop(
          'disabled',
          $(this).find(':selected').val() ? false : true
        );
      }
    );

    function enableSerieIfMakeIsChoosed(name) {
      $('select[name^="' + name + '[make]"]').on('change', function (e) {
        e.preventDefault();

        $('select[name^="' + name + '[serie]"]').prop(
          'disabled',
          $(this).find(':selected').val() ? false : true
        );
      });
    }

    enableSerieIfMakeIsChoosed('stm_for_car_replacement_1');
    enableSerieIfMakeIsChoosed('stm_for_car_replacement_2');
    enableSerieIfMakeIsChoosed('stm_for_car_replacement_3');
    enableSerieIfMakeIsChoosed('stm_for_car_replacement_4');
    enableSerieIfMakeIsChoosed('stm_for_car_replacement_5');

    $('select[name^="stm_f_s[fuel]"]').on('change', function (e) {
      e.preventDefault();

      const value = $(this).val();
      const batteryCapacity = $(
        '.stm_add_car_form .stm_upload_car_form #battery-capacity'
      );
      const range = $('.stm_add_car_form .stm_upload_car_form #range');

      if (value === 'elektromos') {
        $(batteryCapacity).css('display', 'block');
        $(range).css('display', 'block');
      } else {
        $(batteryCapacity).css('display', 'none');
        $(range).css('display', 'none');
      }
    });

    $('#stm-add-car-location').autocomplete({
      source: function (request, response) {
        const apiKey = 'LQZCeZ1aSKZ3IVjL3pJ66dEezw1Cb_9hWMhcl8DDud4';

        $.ajax({
          url: `https://autocomplete.search.hereapi.com/v1/autocomplete?q=${request.term}&apiKey=${apiKey}`,
          type: 'GET',
          dataType: 'json',
          success: function (data) {
            response(
              $.map(data.items, function (item) {
                return {
                  label: item.address.label,
                  value: item.address.label,
                };
              })
            );
          },
        });
      },
    });

    let currentCarReplacementRowIndex = 1;

    const searchParams = new URLSearchParams(window.location.search);
    const isEditing = searchParams.has('edit_car');

    if (isEditing) {
      $(
        '.stm_for_car_replacement_form .stm-form1-intro-unit .row:not(.hidden)'
      ).each(function (index) {
        index++;

        currentCarReplacementRowIndex = index;
      });

      if (currentCarReplacementRowIndex >= 2) {
        $(
          '.stm_for_car_replacement_form .stm-after-car-replacement-deletion'
        ).css('display', 'inline-block');
      }
    }

    $('.stm_for_car_replacement_form .stm-after-car-replacement-addition').on(
      'click',
      function () {
        currentCarReplacementRowIndex++;

        $('.stm_for_car_replacement_form .stm-form1-intro-unit .row').each(
          function () {
            $(
              '.stm_for_car_replacement_form #stm_for_car_replacement_' +
                currentCarReplacementRowIndex
            ).removeClass('hidden');

            $(
              '.stm_for_car_replacement_form .stm-after-car-replacement-deletion'
            ).css('display', 'inline-block');

            if (currentCarReplacementRowIndex >= 5) {
              $(
                '.stm_for_car_replacement_form .stm-after-car-replacement-addition'
              ).css('display', 'none');
            }
          }
        );
      }
    );

    $('.stm_for_car_replacement_form .stm-after-car-replacement-deletion').on(
      'click',
      function () {
        $('.stm_for_car_replacement_form .stm-form1-intro-unit .row').each(
          function (index) {
            if (index === currentCarReplacementRowIndex - 1) {
              $(
                '.stm_for_car_replacement_form #stm_for_car_replacement_' +
                  currentCarReplacementRowIndex
              ).addClass('hidden');

              if (currentCarReplacementRowIndex <= 2) {
                $(
                  '.stm_for_car_replacement_form .stm-after-car-replacement-deletion'
                ).css('display', 'none');
              }

              if (currentCarReplacementRowIndex >= 4) {
                $(
                  '.stm_for_car_replacement_form .stm-after-car-replacement-addition'
                ).css('display', 'inline-block');
              }

              $(
                '.stm_for_car_replacement_form #stm_for_car_replacement_' +
                  currentCarReplacementRowIndex +
                  ' select'
              )
                .val('')
                .trigger('change');
            }
          }
        );

        currentCarReplacementRowIndex--;
      }
    );
  });
})(jQuery);
