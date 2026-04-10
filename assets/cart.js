(function(){
  const cart = [];
  function updateCartUI(){
    const container = document.getElementById('cart-items');
    if(!container) return;
    container.innerHTML = '';
    let total=0;
    cart.forEach(it=>{
      const div = document.createElement('div');
      div.textContent = it.name + ' x'+it.qty+' - R'+(it.price*it.qty).toFixed(2);
      container.appendChild(div);
      total += it.price*it.qty;
    });
    document.getElementById('cart-total').textContent = 'Total: R'+total.toFixed(2);
  }
  document.querySelectorAll('.add-to-cart').forEach(btn=>{
    btn.addEventListener('click', e=>{
      const prod = e.target.closest('.product');
      const id = parseInt(prod.dataset.id);
      const name = prod.querySelector('h3').textContent;
      const price = parseFloat(prod.dataset.price);
      const qty = parseInt(prod.querySelector('.qty').value) || 1;
      const stock = parseInt(prod.dataset.stock);
      if(qty>stock){ alert('Not enough stock'); return; }
      const found = cart.find(c=>c.id===id);
      if(found) found.qty += qty; else cart.push({id,name,price,qty});
      updateCartUI();
    });
  });
  const checkoutBtn = document.getElementById('checkout-btn');
  if(checkoutBtn){
    checkoutBtn.addEventListener('click', ()=>{
      if(cart.length===0){ alert('Cart empty'); return; }
      const total = cart.reduce((s,i)=>s+i.price*i.qty,0);
      fetch('checkout.php', {
        method:'POST',
        headers:{'Content-Type':'application/json'},
        body: JSON.stringify({items:cart, total: total})
      }).then(r=>r.json()).then(j=>{
        if(j.success) { alert('Order placed. ID: '+j.order_id); cart.length=0; updateCartUI(); location.reload(); }
        else alert('Error: '+(j.error||'unknown'));
      }).catch(e=>alert('Network error'));
    });
  }
})();