/* سلة تعمل في المتصفح (localStorage) + فلترة المتجر + طلب عبر واتساب — بديل ووردبريس/ووكومرس في النسخة الثابتة */
(function(){
  'use strict';
  var KEY='salla_cart_v1', ST=window.SALLA_STORE||{products:[],currency:'ر.س',whatsapp:''};
  var $=window.jQuery;
  function byId(id){return ST.products.filter(function(p){return p.id==id})[0]}
  function priceOf(p){return p.sale||p.price}
  function money(n){return Number(n).toLocaleString('ar-SA-u-nu-latn',{maximumFractionDigits:0})+' '+ST.currency}
  function load(){try{return JSON.parse(localStorage.getItem(KEY))||[]}catch(e){return []}}
  function save(c){try{localStorage.setItem(KEY,JSON.stringify(c))}catch(e){} badge()}
  function count(){return load().reduce(function(a,i){return a+i.qty},0)}
  function badge(){var n=count();document.querySelectorAll('.cart-badge').forEach(function(b){b.textContent=n;b.style.display=n>0?'flex':'none'})}
  function add(id,qty,opts){
    qty=Math.max(1,Math.min(99,parseInt(qty,10)||1)); opts=opts||'';
    var c=load(),f=c.filter(function(i){return i.id==id&&i.opts===opts})[0];
    if(f)f.qty=Math.min(99,f.qty+qty);else c.push({id:+id,qty:qty,opts:opts});
    save(c);
  }
  function toast(m){var t=document.getElementById('toast');if(!t)return;t.textContent=m;t.classList.add('show');setTimeout(function(){t.classList.remove('show')},2400)}
  window.SallaCart={load:load,save:save,add:add,count:count};

  /* اعتراض طلب AJAX الخاص بالإضافة للسلة من main.js */
  if($){
    var origPost=$.post;
    $.post=function(url,data,cb){
      if(data&&data.action==='salla_add_to_cart'){
        add(data.product_id,data.quantity||1,'');
        var d=$.Deferred();
        setTimeout(function(){var r={success:true,data:{cart_count:count()}};cb&&cb(r);d.resolve(r)},120);
        return d.promise();
      }
      return origPost.apply($,arguments);
    };
  }

  /* ?add-to-cart=ID (زر اشتري الآن) */
  (function(){
    var q=new URLSearchParams(location.search),id=q.get('add-to-cart');
    if(id&&byId(id)){ add(id,q.get('quantity')||1,''); q.delete('add-to-cart');q.delete('quantity');
      history.replaceState(null,'',location.pathname+(q.toString()?'?'+q:'')); }
  })();

  /* صفحة المنتج: نموذج الإضافة للسلة (الكمية/اللون/المقاس) */
  document.addEventListener('submit',function(e){
    var f=e.target;
    if(!f.matches||!f.matches('.single-cart-form,.sp-sticky-form'))return;
    e.preventDefault();
    var id=(f.querySelector('[name=product_id]')||{}).value;
    var q=document.getElementById('single-qty');var qty=q?parseInt(q.textContent,10):1;
    var o=[];['selected-color','selected-opt-0'].forEach(function(i){var el=document.getElementById(i);if(el)o.push(el.textContent.trim())});
    add(id,qty||1,o.join(' · '));
    toast('تمت الإضافة للسلة');
  },true);
  /* زر اشتري الآن: أضف بالكمية والخيارات ثم انتقل لإتمام الطلب */
  document.addEventListener('click',function(e){
    var a=e.target.closest&&e.target.closest('.single-btn--buy,.sp-sticky-btn--buy');if(!a)return;
    e.preventDefault();e.stopImmediatePropagation();
    var m=(a.getAttribute('href')||'').match(/add-to-cart=(\d+)/);if(!m)return;
    var q=document.getElementById('single-qty');var o=[];
    ['selected-color','selected-opt-0'].forEach(function(i){var el=document.getElementById(i);if(el)o.push(el.textContent.trim())});
    add(m[1],q?parseInt(q.textContent,10):1,o.join(' · '));
    location.href='/checkout/';
  },true);

  /* ═══ المتجر: فلترة وترتيب في المتصفح ═══ */
  function initShop(){
    var grid=document.getElementById('products-grid'),form=document.getElementById('shop-filter-form');
    if(!grid||!form)return;
    var params=new URLSearchParams(location.search);
    var cards=[].slice.call(grid.children).filter(function(c){return c.getAttribute&&c.querySelector('[data-product-id],a')});
    cards.forEach(function(c){var el=c.matches('[data-product-id]')?c:c.querySelector('[data-product-id]');c._pid=el?el.getAttribute('data-product-id'):null;c._p=byId(c._pid)});
    cards=cards.filter(function(c){return c._p});
    var catMap={};
    function apply(){
      var min=parseFloat((form.min_price||{}).value)||0,max=parseFloat((form.max_price||{}).value)||Infinity;
      var rating=parseFloat((form.querySelector('[name=rating_filter]:checked')||form.querySelector('[name=rating_filter]')||{}).value)||0;
      var instock=form.instock&&form.instock.checked,onsale=form.onsale&&form.onsale.checked,newa=form.new_arrivals&&form.new_arrivals.checked;
      var cat=params.get('cat')||'',s=(params.get('s')||'').trim().toLowerCase(),orderby=params.get('orderby')||'';
      var shown=cards.filter(function(c){var p=c._p,pr=priceOf(p);
        if(cat&&p.cat!==cat)return false; if(s&&p.name.toLowerCase().indexOf(s)<0)return false;
        if(pr<min||pr>max)return false; if(rating&&p.rating<rating)return false; if(onsale&&!p.sale)return false;
        if(newa&&p.id<=8)return false; return true});
      var sorted=shown.slice();
      if(orderby==='price')sorted.sort(function(a,b){return priceOf(a._p)-priceOf(b._p)});
      if(orderby==='price-desc')sorted.sort(function(a,b){return priceOf(b._p)-priceOf(a._p)});
      if(orderby==='rating')sorted.sort(function(a,b){return b._p.rating-a._p.rating});
      cards.forEach(function(c){c.style.setProperty('display','none','important')});
      sorted.forEach(function(c){c.style.removeProperty('display');grid.appendChild(c)});
      var rc=document.querySelector('.shop-result-count');if(rc)rc.innerHTML='عرض <strong>'+sorted.length+'</strong> منتجاً';
      var no=document.getElementById('shop-no-products');if(no){no.hidden=sorted.length>0;no.textContent=sorted.length?'':'لا توجد منتجات مطابقة.'}
    }
    /* عنوان الفئة وأزرار الفئات */
    var cat=params.get('cat');
    document.querySelectorAll('.cat-chip').forEach(function(a){
      var m=(a.getAttribute('href')||'').match(/cat=([^&]+)/);var slug=m?m[1]:'';
      a.classList.toggle('active',slug===(cat||''));
      if(!slug)a.setAttribute('href','/shop/');
    });
    if(cat){var act=document.querySelector('.cat-chip.active');var t=document.querySelector('.category-hero-title');if(act&&t)t.textContent=act.textContent.trim()}
    /* منع إعادة تحميل AJAX الخاص بالقالب واستبداله بالفلترة المحلية */
    document.addEventListener('submit',function(e){
      if(e.target!==form)return;e.preventDefault();e.stopImmediatePropagation();apply();
    },true);
    form.addEventListener('change',function(){apply()});
    apply();
  }

  /* ═══ السلة ═══ */
  function esc(s){return String(s).replace(/[&<>"]/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]})}
  function rows(){return load().map(function(i){return{i:i,p:byId(i.id)}}).filter(function(r){return r.p})}
  function totals(){return rows().reduce(function(a,r){return a+priceOf(r.p)*r.i.qty},0)}
  function initCart(){
    var root=document.getElementById('cart-body');if(!root)return;
    function render(){
      var rs=rows();
      if(!rs.length){root.innerHTML='<div class="mw-empty-cart-state"><div class="mw-empty-cart-icon"><svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg></div><h2 class="mw-empty-cart-title">سلتك فارغة</h2><p class="mw-empty-cart-desc">لم تضيفي أي منتجات بعد. تصفحي مجموعتنا واختاري ما يعجبك.</p><a href="/shop/" class="mw-cart-cta-btn">تصفح المتجر</a></div>';return}
      var tr=rs.map(function(r){var p=r.p,sub=priceOf(p)*r.i.qty;
        return '<tr class="woocommerce-cart-form__cart-item cart_item" data-k="'+p.id+'|'+esc(r.i.opts)+'"><td class="product-remove"><a href="#" class="remove mw-cart-remove" data-act="rm" aria-label="إزالة">×</a></td>'+
        '<td class="product-thumbnail"><a href="/product/'+p.slug+'/" class="mw-cart-img-link"><img src="/assets/img/products/p'+p.id+'.svg" alt="" width="80" height="80"></a></td>'+
        '<td class="product-name" data-title="المنتج"><a href="/product/'+p.slug+'/" class="mw-cart-product-name">'+esc(p.name)+'</a>'+(r.i.opts?'<dl class="variation"><dd>'+esc(r.i.opts)+'</dd></dl>':'')+'</td>'+
        '<td class="product-price" data-title="السعر">'+money(priceOf(p))+'</td>'+
        '<td class="product-quantity" data-title="الكمية"><div class="quantity"><button type="button" data-act="dec" class="qty-btn">−</button> <span class="qty-num">'+r.i.qty+'</span> <button type="button" data-act="inc" class="qty-btn">+</button></div></td>'+
        '<td class="product-subtotal mw-cart-subtotal" data-title="الإجمالي">'+money(sub)+'</td></tr>'}).join('');
      var t=totals();
      root.innerHTML='<div class="mw-cart-layout"><div class="mw-cart-main"><div class="mw-cart-card"><div class="mw-cart-card-header"><h3>'+count()+' منتج في السلة</h3></div>'+
      '<table class="mw-cart-table shop_table shop_table_responsive cart woocommerce-cart-form__contents"><thead><tr><th class="product-remove"></th><th class="product-thumbnail"></th><th class="product-name">المنتج</th><th class="product-price">السعر</th><th class="product-quantity">الكمية</th><th class="product-subtotal">الإجمالي</th></tr></thead><tbody>'+tr+'</tbody></table></div>'+
      '<a href="/shop/" class="mw-continue-shopping">متابعة التسوق</a></div>'+
      '<div class="mw-cart-sidebar"><div class="cart-collaterals"><div class="cart_totals"><h2>ملخص الطلب</h2><table class="shop_table shop_table_responsive"><tbody><tr class="cart-subtotal"><th>المجموع الفرعي</th><td>'+money(t)+'</td></tr><tr class="order-total"><th>الإجمالي</th><td><strong>'+money(t)+'</strong></td></tr></tbody></table><div class="wc-proceed-to-checkout"><a href="/checkout/" class="checkout-button button alt wc-forward" style="display:block;text-align:center">إتمام الطلب</a></div></div></div></div></div>';
    }
    root.addEventListener('click',function(e){
      var b=e.target.closest('[data-act]');if(!b)return;e.preventDefault();
      var tr=b.closest('tr'),k=tr.getAttribute('data-k').split('|'),c=load(),it=c.filter(function(i){return i.id==k[0]&&(i.opts||'')===(k[1]||'').replace(/&amp;/g,'&')})[0];
      if(!it){it=c.filter(function(i){return i.id==k[0]})[0]}
      if(!it)return;var a=b.getAttribute('data-act');
      if(a==='rm')c=c.filter(function(i){return i!==it});
      else if(a==='inc')it.qty=Math.min(99,it.qty+1);
      else if(a==='dec'){it.qty--;if(it.qty<1)c=c.filter(function(i){return i!==it})}
      save(c);render();
    });
    render();
  }

  /* ═══ إتمام الطلب → واتساب ═══ */
  function initCheckout(){
    var form=document.getElementById('checkout-form');if(!form)return;
    var rs=rows();
    if(!rs.length){document.getElementById('checkout-root').insertAdjacentHTML('beforeend','<div class="mw-empty-cart-state" style="padding:40px 16px"><h2 class="mw-empty-cart-title">سلتك فارغة</h2><a href="/shop/" class="mw-cart-cta-btn">تصفح المتجر</a></div>');form.style.display='none';return}
    document.getElementById('co-count').textContent=count()+' منتج';
    document.getElementById('co-items').innerHTML=rs.map(function(r){var p=r.p;return '<div class="sco-item"><div class="sco-item__img-wrap"><img class="sco-item__img" src="/assets/img/products/p'+p.id+'.svg" alt="" width="60" height="60"><span class="sco-item__qty">'+r.i.qty+'</span></div><div class="sco-item__info"><p class="sco-item__name">'+esc(p.name)+'</p>'+(r.i.opts?'<p class="sco-item__variant">'+esc(r.i.opts)+'</p>':'')+'</div><div class="sco-item__price">'+money(priceOf(p)*r.i.qty)+'</div></div>'}).join('');
    var t=totals();document.getElementById('co-sub').textContent=money(t);document.getElementById('co-total').textContent=money(t);
    form.addEventListener('submit',function(e){
      e.preventDefault();
      if(!form.name.value.trim()||!form.phone.value.trim()||!form.city.value.trim()||!form.address.value.trim()){toast('يرجى تعبئة جميع الحقول المطلوبة');return}
      var lines=rs.map(function(r,i){return (i+1)+'- '+r.p.name+(r.i.opts?' ('+r.i.opts+')':'')+' × '+r.i.qty+' = '+money(priceOf(r.p)*r.i.qty)});
      var msg='طلب جديد من '+(ST.name||'المتجر')+'\n\n'+lines.join('\n')+'\n\nالإجمالي: '+money(t)+'\n\nالاسم: '+form.name.value+'\nالجوال: '+form.phone.value+'\nالمدينة: '+form.city.value+'\nالعنوان: '+form.address.value+(form.notes.value?'\nملاحظات: '+form.notes.value:'');
      var url='https://wa.me/'+ST.whatsapp+'?text='+encodeURIComponent(msg);
      save([]);window.location.href=url;
    });
  }

  document.addEventListener('DOMContentLoaded',function(){badge();initShop();initCart();initCheckout()});
})();
