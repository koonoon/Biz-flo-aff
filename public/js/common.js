// 모든 AJAX 요청에 대해 자동으로 로딩 애니메이션 처리
$(document).ajaxStart(function() {
    $('#loading').show(); // 요청이 시작되면 로딩 애니메이션 표시
});

$(document).ajaxStop(function() {
    $('#loading').hide(); // 모든 AJAX 요청이 완료되면 로딩 애니메이션 숨김
});

$(document).ajaxError(function() {
    $('#loading').hide(); // 오류가 발생한 경우 로딩 애니메이션 숨김
});

// alert
function alertMsg(msg) {
    $('.msgArea').html('');
    $('.msgArea').html(msg);
    $('#modalAlertMsg').modal('show');
}

// success alert
function alertMsgSuccess(msg) {
    $('.msgSuccessArea').html('');
    $('.msgSuccessArea').html(msg);
    $('#modalAlertMsgSuccess').modal('show');
}

// error alert
function alertMsgError(msg, msg2) {
    $('.msgErrorArea').html('');
    $('.msgErrorDetailArea').html('');
    $('.msgErrorArea').html(msg);
    $('.msgErrorDetailArea').html(msg2);
    $('#modalAlertMsgError').modal('show');
}

// parsley message
function parsleyMsg(obj, msg, msg_type = '') {
    const $input = $(obj);

    // 기존 parsley 오류 메시지 제거
    $input.nextAll('.parsley-errors-list').remove();

    var addClass = '';
    if(msg_type === 'success') addClass = ' tx-success';
    else if(msg_type === 'warning') addClass = ' tx-warning';
    else if(msg_type === 'info') addClass = ' tx-info';

    // 새 커스텀 메시지 삽입
    $input.removeClass('parsley-success'); // 기존 parsley 성공 클래스 제거
    $input.removeClass('parsley-error'); // 기존 parsley 오류 클래스 제거
    if(msg_type === 'success') $input.addClass('parsley-success'); // parsley 성공 클래스 추가
    else $input.addClass('parsley-error'); // parsley 오류 클래스 추가
    $input.after(`
    <ul class="parsley-errors-list filled custom-error">
        <li class="` + addClass + `">` + msg + `</li>
    </ul>
    `);
}

// Datepicker
$('.fc-datepicker, .fc-datepicker2').datepicker({
    dateFormat: 'yy/mm/dd',
    showOtherMonths: true,
    selectOtherMonths: true,
});

// Timepicker
$('.fc-timepicker').timepicker({
    timeFormat: 'H:i',
    step: 30,
});

// 파일 선택 이벤트 핸들러
$('.custom-file-input').on('change', function () {
    // 선택한 파일의 이름 가져오기
    var fileName = $(this).val().split('\\').pop();

    // 파일명이 없으면 기본 텍스트 표시
    if (!fileName) {
        fileName = '파일 선택...';
    }

    // 파일명을 <span> 태그에 업데이트
    $(this).next('.custom-file-control').text(fileName);
});

function validateDateFormat(date) {
    var datePattern = /^\d{4}\/\d{2}\/\d{2}$/; // YYYY/MM/DD 형식
    return datePattern.test(date);
}

// 왼족 서브 메뉴 on/off
$(document).ready(function() {
    var currentUrl = window.location.href; // 현재 url 가져오기
    const arrSubPath = {
        '/banner/':2,
        '/report/':3,
        '/config/':4,
        '/user/':1,
    };
    
    $('.br-menu-link').removeClass('show-sub'); // 서브 메뉴 off
    // url 체크 서브 메뉴 on
    for (const [path, idx] of Object.entries(arrSubPath)) {
        if (currentUrl.indexOf(path) !== -1) {
            $('.br-menu-link:eq('+idx+')').trigger('click'); // 서브 메뉴 on
            break;
        }
    }
});
