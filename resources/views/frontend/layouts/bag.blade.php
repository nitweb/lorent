<aside class="drawer bag" id="bag" aria-label="Shopping bag">
    <div class="drawer__head"><h2>Shopping Bag</h2><button class="icon-btn" type="button" data-close aria-label="Close bag"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg></button></div>
    <div class="drawer__body" data-bag-items></div>
    <div class="bag__foot" data-bag-foot hidden>
        <div class="bag__total"><span>Subtotal</span><span data-bag-total></span></div>
        <a class="btn" href="{{ route('checkout.show') }}" data-bag-checkout>Checkout</a>
        <a class="btn btn--ghost" href="{{ route('cart.index') }}" data-view-bag>View bag</a>
    </div>
</aside>
