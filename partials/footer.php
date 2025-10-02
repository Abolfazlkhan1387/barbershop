    <footer class="site-footer">
        <div class="container footer-inner">
            <p>© <span id="year"></span> <?php echo t('site.brand','زیباآرا'); ?> — <?php echo ($loc==='fa'?'کلیه حقوق محفوظ است.':'All rights reserved.'); ?></p>
            <nav aria-label="<?php echo ($loc==='fa'?'لینک‌های فوتر':'Footer links'); ?>">
                <a href="#"><?php echo t('footer.terms','قوانین و مقررات'); ?></a>
                <a href="#"><?php echo t('footer.privacy','حریم خصوصی'); ?></a>
                <a href="contact.php"><?php echo t('footer.support','پشتیبانی'); ?></a>
            </nav>
        </div>
    </footer>

    <div class="mini-cart" id="miniCart" role="dialog" aria-modal="true" aria-labelledby="miniCartTitle" hidden>
        <div class="mini-cart-header">
            <h3 id="miniCartTitle"><?php echo t('minicart.title','سبد خرید'); ?></h3>
            <button id="closeCart" class="icon-btn" aria-label="<?php echo ($loc==='fa'?'بستن':'Close'); ?>">✕</button>
        </div>
        <div id="miniCartBody" class="mini-cart-body" aria-live="polite"></div>
        <div class="mini-cart-footer">
            <div class="mini-cart-total">
                <span><?php echo t('minicart.total','جمع کل:'); ?></span>
                <strong id="miniCartTotal">0</strong>
                <span><?php echo t('currency.toman','تومان'); ?></span>
            </div>
            <button class="button primary" id="checkoutBtn"><?php echo t('checkout.cta','ادامه فرایند خرید'); ?></button>
        </div>
    </div>

    <!-- Product Detail Modal -->
    <div class="product-modal" id="productModal" role="dialog" aria-modal="true" aria-labelledby="productModalTitle" hidden>
        <div class="product-modal-content">
            <div class="product-modal-header">
                <h3 class="product-modal-title" id="productModalTitle"><?php echo t('modal.product_details','جزئیات محصول'); ?></h3>
                <button id="productModalClose" class="product-modal-close" aria-label="<?php echo ($loc==='fa'?'بستن':'Close'); ?>">✕</button>
            </div>
            <div class="product-modal-body">
                <div class="product-detail-grid">
                    <div class="product-detail-image">
                        <img src="https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?auto=format&fit=crop&w=400&q=60" alt="<?php echo t('modal.product_image_alt','محصول'); ?>">
                    </div>
                    <div class="product-detail-info">
                        <h3><?php echo t('modal.product_name','نام محصول'); ?></h3>
                        <div class="product-detail-price">0 <?php echo t('currency.toman','تومان'); ?></div>
                        <p class="product-detail-description"><?php echo t('modal.product_description','توضیحات محصول'); ?></p>
                    </div>
                </div>
                
                <form id="orderForm" class="order-form">
                    <h4><?php echo ($loc==='fa'?'اطلاعات سفارش':'Order Information'); ?></h4>
                    
                    <div class="quantity-selector">
                        <label><?php echo ($loc==='fa'?'تعداد:':'Quantity:'); ?></label>
                        <div class="quantity-controls">
                            <button type="button" class="qty-btn-modal" data-action="dec">-</button>
                            <input type="number" class="qty-input" value="1" min="1" max="99">
                            <button type="button" class="qty-btn-modal" data-action="inc">+</button>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="customerName"><?php echo ($loc==='fa'?'نام و نام خانوادگی:':'Full Name:'); ?></label>
                        <input type="text" id="customerName" name="customerName" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="customerPhone"><?php echo ($loc==='fa'?'شماره تماس:':'Phone Number:'); ?></label>
                        <input type="tel" id="customerPhone" name="customerPhone" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="customerAddress"><?php echo ($loc==='fa'?'آدرس:':'Address:'); ?></label>
                        <textarea id="customerAddress" name="customerAddress" rows="3" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="orderNotes"><?php echo ($loc==='fa'?'یادداشت (اختیاری):':'Notes (Optional):'); ?></label>
                        <textarea id="orderNotes" name="orderNotes" rows="2"></textarea>
                    </div>
                    
                    <div class="order-summary">
                        <div class="order-summary-row">
                            <span><?php echo ($loc==='fa'?'قیمت واحد:':'Unit Price:'); ?></span>
                            <span class="unit-price">0 تومان</span>
                        </div>
                        <div class="order-summary-row">
                            <span><?php echo ($loc==='fa'?'تعداد:':'Quantity:'); ?></span>
                            <span class="quantity-display">1</span>
                        </div>
                        <div class="order-summary-row">
                            <span><?php echo ($loc==='fa'?'جمع کل:':'Total:'); ?></span>
                            <span class="total-price">0 تومان</span>
                        </div>
                    </div>
                    
                    <div class="modal-actions">
                        <button type="button" class="btn-modal secondary" onclick="closeProductModal()">
                            <?php echo ($loc==='fa'?'انصراف':'Cancel'); ?>
                        </button>
                        <button type="submit" class="btn-modal primary">
                            <?php echo ($loc==='fa'?'افزودن به سبد خرید':'Add to Cart'); ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Login Required Modal -->
    <div class="login-modal" id="loginModal" role="dialog" aria-modal="true" aria-labelledby="loginModalTitle" hidden>
        <div class="login-modal-content">
            <div class="login-modal-header">
                <h3 class="login-modal-title" id="loginModalTitle"><?php echo t('order.login_required', 'برای ثبت سفارش باید وارد حساب کاربری خود شوید'); ?></h3>
                <button id="loginModalClose" class="login-modal-close" aria-label="<?php echo t('order.close', 'بستن'); ?>">✕</button>
            </div>
            <div class="login-modal-body">
                <p class="login-modal-message">
                    <?php echo t('order.login_message', 'برای افزودن محصولات به سبد خرید، ابتدا باید وارد حساب کاربری خود شوید.'); ?>
                </p>
                <div class="login-modal-actions">
                    <a href="index.php" class="button primary"><?php echo t('order.back_to_home', 'برگشت به خانه'); ?></a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Pass language info to JavaScript
        window.siteLang = '<?php echo $loc; ?>';
        window.isRTL = <?php echo ($meta['dir'] === 'rtl') ? 'true' : 'false'; ?>;
    </script>
    <script src="assets/js/main.js"></script>
    <script>document.getElementById('year').textContent = new Date().getFullYear().toString();</script>
</body>
</html>


