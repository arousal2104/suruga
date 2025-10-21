$(document).ready(function() {
  //---------------------------------
  // SP時横スクロール UI
  //---------------------------------

  new ScrollHint('.scroll', {
    i18n: {
      scrollable: '横スクロールできます'
    }
  });

  
  //---------------------------------
  // Smooth Scrolling
  //---------------------------------

  $('a[href^="#"]').click(function(){

    var the_id = $(this).attr("href");

    $('html, body').animate({
      scrollTop:$(the_id).offset().top-50
    }, 'slow');

    return false;
  });


  $('.btn-default').click(function() {
    $('#check_privacy_policy').prop('checked', false);
  });

});


//--------------------------------------
//　header　演出
//--------------------------------------

$(function(){
  var pos = 0;
  var header = $('header');
  
  $(window).on('scroll', function(){
    if($(this).scrollTop() < pos || $(this).scrollTop() < 400){
      header.removeClass('hide');
    }else{
      header.addClass('hide');
    }
    pos = $(this).scrollTop();
  });
});


//--------------------------------------
//　アコーディオンメニュー
//--------------------------------------

(function ($) {
  $(function () {
    $('#nav-toggle').on('click', function () {
      $('header').toggleClass('open');
      $('#gloval-nav').slideToggle();
    });
  });
})(jQuery);


//--------------------------------------
//　アニメーション　ふわっと演出
//--------------------------------------
// window.onload = function() {
//   scroll_effect();

//   $(window).scroll(function(){
//    scroll_effect();
//   });

//   function scroll_effect(){
//    $('.fadein').each(function(){
//     var elemPos = $(this).offset().top;
//     var scroll = $(window).scrollTop();
//     var windowHeight = $(window).height();
//     if (scroll > elemPos - windowHeight){
//      $(this).addClass('scrollin');
//     }
//    });
//   }
// };


//--------------------------------------
//　loop-slick
//--------------------------------------

$(document).ready(function() {
  $('#loop-slick').slick({
    arrows: false,
    autoplay: true,
    autoplaySpeed: 1,
    cssEase: 'linear',
    speed: 5000,
    slidesToShow: 7,
    slidesToScroll: 1,
    responsive: [
      {
        breakpoint: 769, // 768px以下のサイズに適用
        settings: {
        slidesToShow: 4,
        },
      },
      {
        breakpoint: 400, // 399px以下のサイズに適用
        settings: {
        slidesToShow: 2,
        },
      },
    ],
  });
});


//--------------------------------------
//　wp-slick
//--------------------------------------

$(document).ready(function() {
  $('#wp-slick').slick({
    arrows: true,
    autoplay: true,
    slidesToShow: 1,
    slidesToScroll: 1,
  });
});



//--------------------------------------
//　faq　プルダウン
//--------------------------------------

$(document).ready(function(){
  $(".question").on("click", function() {
    $(this).toggleClass('open');
    $(this).next().slideToggle(400);
  });
});


//--------------------------------------
//　絞り込み
//--------------------------------------

var searchBox = '.search-box'; // 絞り込む項目を選択するエリア
var listItem = '.list_item';   // 絞り込み対象のアイテム
var hideClass = 'is-hide';     // 絞り込み対象外の場合に付与されるclass名

$(function() {
  // 絞り込み項目を変更した時
  $(document).on('change', searchBox + ' input', function() {
    search_filter();
  });
});

/**
 * リストの絞り込みを行う
 */
function search_filter() {
  // 非表示状態を解除
  $(listItem).removeClass(hideClass);
  for (var i = 0; i < $(searchBox).length; i++) {
    var name = $(searchBox).eq(i).find('input').attr('name');
    // 選択されている項目を取得
    var searchData = get_selected_input_items(name);
    // 選択されている項目がない、またはALLを選択している場合は飛ばす
    if(searchData.length === 0 || searchData[0] === '') {
      continue;
    }
    // リスト内の各アイテムをチェック
    for (var j = 0; j < $(listItem).length; j++) {
      // アイテムに設定している項目を取得
      var itemData = get_setting_values_in_item($(listItem).eq(j), name);
      // 絞り込み対象かどうかを調べる
      var check = array_match_check(itemData, searchData);
      if(!check) {
        $(listItem).eq(j).addClass(hideClass);
      }
    }
  }
}

/**
 * inputで選択されている値の一覧を取得する
 * @param  {String} name 対象にするinputのname属性の値
 * @return {Array}       選択されているinputのvalue属性の値
 */
function get_selected_input_items(name) {
  var searchData = [];
  $('[name=' + name + ']:checked').each(function() {
    searchData.push($(this).val());
  });
  return searchData;
}

/**
 * リスト内のアイテムに設定している値の一覧を取得する
 * @param  {Object} target 対象にするアイテムのjQueryオブジェクト
 * @param  {String} data   対象にするアイテムのdata属性の名前
 * @return {Array}         対象にするアイテムのdata属性の値
 */
function get_setting_values_in_item(target, data) {
  var itemData = target.data(data);
  if(!Array.isArray(itemData)) {
    itemData = [itemData];
  }
  return itemData;
}

/**
 * 2つの配列内で一致する文字列があるかどうかを調べる
 * @param  {Array} arr1 調べる配列1
 * @param  {Array} arr2 調べる配列2
 * @return {Boolean}    一致する値があるかどうか
 */
function array_match_check(arr1, arr2) {
  // 絞り込み対象かどうかを調べる
  var arrCheck = false;
  for (var i = 0; i < arr1.length; i++) {
    if(arr2.indexOf(arr1[i]) >= 0) {
      arrCheck = true;
      break;
    }
  }
  return arrCheck;
}


//--------------------------------------
//　カイロス　確認画面遷移先修正
//--------------------------------------

// (function($){
//   $(function(){
//     $('#frame_div > iframe').on('load',function(){
//       var frameHeight = $('#frame_div').height();
//       $(window).scrollTop(0);
//     });
//   });
// })(jQuery);

(function($){
  $(function(){
    $('#frame_div > iframe').on('load', function(){
      var frameHeight = $('#frame_div').height();
      $(window).scrollTop(0); // ページを上部にスクロール
    });

    // ページ内リンクのクリックイベントを監視して、スムーズスクロールを無効化する
    $('a[href^="#"]').on('click', function(event) {
      var target = $(this.getAttribute('href'));
      if( target.length ) {
          event.preventDefault(); // デフォルトのスムーズスクロールを無効化
          $('html, body').scrollTop(target.offset().top); // アニメーションなしで即座にページを移動
      }
    });
  });
})(jQuery);


//--------------------------------------
//　cookie
//--------------------------------------

(function($) {
  var expire = 365; // 有効期限（日）
  var cc = $('.cookie-consent');
  var ca = $('.cookie-agree');
  var flag = localStorage.getItem('popupFlag');

  if (flag != null) {
    var data = JSON.parse(flag);
    if (data['value'] == 'true') {
      popup();
    } else {
      var current = new Date();
      if (current.getTime() > data['expire']) {
        setWithExpiry('popupFlag', 'true', expire);
        popup();
      }
    }
  } else {
    setWithExpiry('popupFlag', 'true', expire);
    popup();
  }

  ca.on('click', function() {
    cc.addClass('cc-hide1');
    setWithExpiry('popupFlag', 'false', expire);
  });

  function setWithExpiry(key, value, expire) {
    var current = new Date();
    expire = current.getTime() + expire * 24 * 3600 * 1000;
    var item = {
      value: value,
      expire: expire
    };
    localStorage.setItem(key, JSON.stringify(item));
  }

  function popup() {
    cc.addClass('is-show');
  }
})(jQuery);