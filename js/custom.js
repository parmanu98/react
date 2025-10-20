jQuery(document).ready(function() {
    jQuery('[data-toggle="tooltip"]').tooltip({
        'placement': 'top',
        'html': true
    });

    jQuery("#menu-toggle").click(function() {
        jQuery(this).parents('body').toggleClass("nav-open");
    });

    jQuery('.toggle-folder-collapse').click(function() {
        jQuery(this).parent().parent().toggleClass('open user-opened');
        jQuery(this).parent().parent().children('.user-opened').toggleClass('display-requests');
    });

    jQuery('.is-expandable').click(function() {
        jQuery('body').addClass("model-open");
        jQuery('.modal').addClass("in");
        jQuery('.modal').css("display", "block");
    });

    jQuery('.modal-header .close').click(function() {
        jQuery('body').removeClass("model-open");
        jQuery('.modal').removeClass("in");
        jQuery('.modal').css("display", "none");
    });

    jQuery('.click-to-expand-wrapper').click(function() {
        var content = jQuery(this).html();
        jQuery('.modal-body').children('pre').html(content);
    });

    jQuery('#code-languages').change();
});

jQuery(document).on('change', '#code-languages', function() {
    var dis = jQuery(this);
    var reqDiv = '';
    // var cnt = 0;

    jQuery.ajax({
        url: jQuery('#ajax_url').val(),
        method: 'POST',
        dataType: 'json',
        data: {'language': dis.val()}
    })
    .done(function(data) {
        jQuery.each(data, function(k, v) {
            // cnt++;
            // console.log(cnt + ' - ' + k + ': ' + v);
            reqDiv = jQuery('.formatted-requests[data-id=' + k + ']');
            reqDiv.attr('data-lang', dis.children('option:selected').data('lang'));
            reqDiv.find('code').html(v);
        });
        // reset();
    })
    .fail(function(jqXHR, textStatus) {
        console.log("error: " + textStatus);
    });
});

jQuery(document).on('click', 'button.copy-snippet', function() {
    var dis = jQuery(this);
    var dataContentType = dis.data('content-type');
    copyToClipboard(dis.parent().find('pre[data-content-type="' + dataContentType + '"] code'));
});

jQuery(document).on('click', '.example-name-dropdown .dropdown-menu li', function() {
    var dis = jQuery(this);
    var dataId = dis.data('request-info');
    var dataIdParent = dis.data('request-name');
    var dataText = dis.text();

    jQuery('#' + dataIdParent + '_dropdown').attr('title', dataText);
    jQuery('#' + dataIdParent + '_dropdown .example-name__label').text(dataText);

    jQuery('.formatted-requests[data-parent-id=' + dataIdParent + ']').fadeOut('fast');
    jQuery('.formatted-requests[data-id=' + dataId + ']').fadeIn('slow');

    jQuery('.example-response[data-parent-id=' + dataIdParent + ']').fadeOut('fast');
    jQuery('.example-response[data-id=' + dataId + ']').fadeIn('slow');
});

function copyToClipboard(element) {
    var $temp = jQuery("<input>");
    jQuery("body").append($temp);
    $temp.val(element.text()).select();
    document.execCommand("copy");
    $temp.remove();
}
