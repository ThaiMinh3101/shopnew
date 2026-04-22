function buildAppUrl(path) {
    if (typeof window.appUrl === 'function') {
        return window.appUrl(path);
    }
    return path;
}
function Buyacc(id) {
    $('#btnThanhToan').html('<i class="bx bx-loader ws-mr-1 ws-mt-1"></i> Đang xử lý...').prop('disabled',
        true);
    $.ajax({
        url: buildAppUrl("/model/buy/account"),
        method: "POST",
        dataType: "JSON",
        data: {
            csrf_token: csrf_token,
            id: id,
        },
        success: function (respone) {
            if (respone.status == 'success') {
                showMessage(respone.msg, 'success');
                setTimeout(function () { location.href = buildAppUrl('/customer/nicks'); }, 1000);
            } else {
                showMessage(respone.msg, 'error');
            }
            $('#btnThanhToan').html('Xác nhận mua').prop('disabled', false);
        },
        error: function () {
            showMessage('Không thể xử lý', 'error');
            $('#btnThanhToan').html('Xác nhận mua').prop('disabled', false);
        }

    });
};

function Favourite(id) {
    $.ajax({
        url: buildAppUrl("/model/favourite"),
        method: "POST",
        dataType: "JSON",
        data: {
            csrf_token: csrf_token,
            id: id,
        },
        success: function (respone) {
            if (respone.status == 'success') {
                showMessage(respone.msg, 'success');
                setTimeout("location.href = '';", 1000);
            } else {
                showMessage(respone.msg, 'error');
            }
        },
        error: function () {
            showMessage('Không thể xử lý', 'error');
        }

    });
};
$(document).ready(function() {
    $(window).scroll(function() {
        if ($(this).scrollTop() > 200) {
            $('#backToTop').fadeIn();
        } else {
            $('#backToTop').fadeOut();
        }
    });
    $('#backToTop').click(function() {
        $('html, body').animate({ scrollTop: 0 }, '300');
        return false;
    });
});