<script>
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        document.documentElement.classList.add('js-reveal');
    }
</script>

<style>
    @keyframes menuRise {
        from { opacity: 0; transform: translateY(40px) scale(.96); }
        to   { opacity: 1; transform: translateY(0) scale(1); }
    }
    @keyframes menuSlide {
        from { opacity: 0; transform: translateX(40px); }
        to   { opacity: 1; transform: translateX(0); }
    }

    /* قبل الظهور: مخفي */
    .js-reveal .menu .section-title:not(.in-view),
    .js-reveal .menu .category-title:not(.in-view),
    .js-reveal .menu .card:not(.in-view) { opacity: 0; }

    /* عند الظهور: يطلع بالأنيميشن (backwards عشان ما يخرب حركة الـ hover بعدين) */
    .js-reveal .menu .section-title.in-view { animation: menuRise .8s ease backwards; }
    .js-reveal .menu .category-title.in-view { animation: menuSlide .7s ease backwards; }
    .js-reveal .menu .card.in-view {
        animation: menuRise .7s cubic-bezier(.2,.8,.2,1) backwards;
        animation-delay: var(--delay, 0s);
    }
</style>

{{-- ============ قائمة الطعام (مكتوبة يدوي الحين) ============ --}}
<section class="menu" id="menu">

    <div class="section-title">
        <h2>قائمة الطعام <span class="en">| Our Menu</span></h2>
        <p>اضغط على أي طبق لتشوف تفاصيله | Tap any dish for details</p>
    </div>

    {{-- ===== الأطباق الرئيسية ===== --}}
    <div class="category" id="main">
        <div class="category-title">
            <h3>الأطباق الرئيسية</h3>
            <span class="en">Main Dishes</span>
            <span class="jp">主菜</span>
        </div>

        <div class="products">

            {{-- الكرت: البيانات داخل data-* وتطلع في النافذة لما تضغطين عليه --}}
            <div class="card" tabindex="0" role="button"
                 data-ar="السوشي" data-en="Sushi" data-jp="寿司"
                 data-desc="أرز ياباني مع السمك الطازج" data-price="28"
                 data-cat="الأطباق الرئيسية" data-cat-en="Main Dishes"
                 data-ing-ar="أرز، سمك طازج، أعشاب بحرية" data-ing-en="Rice, fresh fish, nori">
                <div class="photo"><span>寿司</span></div>
                <div class="card-content">
                    <h4>السوشي</h4>
                    <div class="english-name">Sushi</div>
                    <p class="description">أرز ياباني مع السمك الطازج</p>
                    <div class="price">28 SAR</div>
                    <span class="more">التفاصيل | Details ›</span>
                </div>
            </div>

            {{-- الكرت: البيانات داخل data-* وتطلع في النافذة لما تضغطين عليه --}}
            <div class="card" tabindex="0" role="button"
                 data-ar="الرامن" data-en="Ramen" data-jp="拉麺"
                 data-desc="شوربة يابانية مع النودلز" data-price="32"
                 data-cat="الأطباق الرئيسية" data-cat-en="Main Dishes"
                 data-ing-ar="نودلز، مرق، بيض" data-ing-en="Noodles, broth, egg">
                <div class="photo"><span>拉麺</span></div>
                <div class="card-content">
                    <h4>الرامن</h4>
                    <div class="english-name">Ramen</div>
                    <p class="description">شوربة يابانية مع النودلز</p>
                    <div class="price">32 SAR</div>
                    <span class="more">التفاصيل | Details ›</span>
                </div>
            </div>

            {{-- الكرت: البيانات داخل data-* وتطلع في النافذة لما تضغطين عليه --}}
            <div class="card" tabindex="0" role="button"
                 data-ar="دجاج الترياكي" data-en="Teriyaki Chicken" data-jp="照焼"
                 data-desc="دجاج بصوص الترياكي" data-price="35"
                 data-cat="الأطباق الرئيسية" data-cat-en="Main Dishes"
                 data-ing-ar="دجاج، صوص ترياكي، أرز" data-ing-en="Chicken, teriyaki sauce, rice">
                <div class="photo"><span>照焼</span></div>
                <div class="card-content">
                    <h4>دجاج الترياكي</h4>
                    <div class="english-name">Teriyaki Chicken</div>
                    <p class="description">دجاج بصوص الترياكي</p>
                    <div class="price">35 SAR</div>
                    <span class="more">التفاصيل | Details ›</span>
                </div>
            </div>

            {{-- الكرت: البيانات داخل data-* وتطلع في النافذة لما تضغطين عليه --}}
            <div class="card" tabindex="0" role="button"
                 data-ar="البنتو" data-en="Bento Box" data-jp="弁当"
                 data-desc="وجبة يابانية متنوعة" data-price="42"
                 data-cat="الأطباق الرئيسية" data-cat-en="Main Dishes"
                 data-ing-ar="أرز، دجاج، خضار" data-ing-en="Rice, chicken, vegetables">
                <div class="photo"><span>弁当</span></div>
                <div class="card-content">
                    <h4>البنتو</h4>
                    <div class="english-name">Bento Box</div>
                    <p class="description">وجبة يابانية متنوعة</p>
                    <div class="price">42 SAR</div>
                    <span class="more">التفاصيل | Details ›</span>
                </div>
            </div>

        </div>
    </div>

    {{-- ===== الحلويات ===== --}}
    <div class="category" id="desserts">
        <div class="category-title">
            <h3>الحلويات</h3>
            <span class="en">Desserts</span>
            <span class="jp">甘味</span>
        </div>

        <div class="products">

            {{-- الكرت: البيانات داخل data-* وتطلع في النافذة لما تضغطين عليه --}}
            <div class="card" tabindex="0" role="button"
                 data-ar="كيكة الماتشا" data-en="Matcha Cake" data-jp="抹茶"
                 data-desc="كيكة يابانية بنكهة الشاي الأخضر" data-price="22"
                 data-cat="الحلويات" data-cat-en="Desserts"
                 data-ing-ar="دقيق، بيض، ماتشا" data-ing-en="Flour, eggs, matcha">
                <div class="photo"><span>抹茶</span></div>
                <div class="card-content">
                    <h4>كيكة الماتشا</h4>
                    <div class="english-name">Matcha Cake</div>
                    <p class="description">كيكة يابانية بنكهة الشاي الأخضر</p>
                    <div class="price">22 SAR</div>
                    <span class="more">التفاصيل | Details ›</span>
                </div>
            </div>

            {{-- الكرت: البيانات داخل data-* وتطلع في النافذة لما تضغطين عليه --}}
            <div class="card" tabindex="0" role="button"
                 data-ar="آيس كريم الماتشا" data-en="Matcha Ice Cream" data-jp="氷菓"
                 data-desc="آيس كريم بنكهة الماتشا" data-price="18"
                 data-cat="الحلويات" data-cat-en="Desserts"
                 data-ing-ar="حليب، ماتشا، سكر" data-ing-en="Milk, matcha, sugar">
                <div class="photo"><span>氷菓</span></div>
                <div class="card-content">
                    <h4>آيس كريم الماتشا</h4>
                    <div class="english-name">Matcha Ice Cream</div>
                    <p class="description">آيس كريم بنكهة الماتشا</p>
                    <div class="price">18 SAR</div>
                    <span class="more">التفاصيل | Details ›</span>
                </div>
            </div>

            {{-- الكرت: البيانات داخل data-* وتطلع في النافذة لما تضغطين عليه --}}
            <div class="card" tabindex="0" role="button"
                 data-ar="دوراياكي" data-en="Dorayaki" data-jp="銅鑼"
                 data-desc="فطائر يابانية بحشوة حلوة" data-price="20"
                 data-cat="الحلويات" data-cat-en="Desserts"
                 data-ing-ar="دقيق، بيض، حشوة حلوة" data-ing-en="Flour, eggs, sweet filling">
                <div class="photo"><span>銅鑼</span></div>
                <div class="card-content">
                    <h4>دوراياكي</h4>
                    <div class="english-name">Dorayaki</div>
                    <p class="description">فطائر يابانية بحشوة حلوة</p>
                    <div class="price">20 SAR</div>
                    <span class="more">التفاصيل | Details ›</span>
                </div>
            </div>

        </div>
    </div>

    {{-- ===== المشروبات ===== --}}
    <div class="category" id="drinks">
        <div class="category-title">
            <h3>المشروبات</h3>
            <span class="en">Drinks</span>
            <span class="jp">飲物</span>
        </div>

        <div class="products">

            {{-- الكرت: البيانات داخل data-* وتطلع في النافذة لما تضغطين عليه --}}
            <div class="card" tabindex="0" role="button"
                 data-ar="شاي الماتشا" data-en="Matcha Tea" data-jp="茶"
                 data-desc="شاي أخضر ياباني تقليدي" data-price="15"
                 data-cat="المشروبات" data-cat-en="Drinks"
                 data-ing-ar="ماتشا، ماء" data-ing-en="Matcha, water">
                <div class="photo"><span>茶</span></div>
                <div class="card-content">
                    <h4>شاي الماتشا</h4>
                    <div class="english-name">Matcha Tea</div>
                    <p class="description">شاي أخضر ياباني تقليدي</p>
                    <div class="price">15 SAR</div>
                    <span class="more">التفاصيل | Details ›</span>
                </div>
            </div>

            {{-- الكرت: البيانات داخل data-* وتطلع في النافذة لما تضغطين عليه --}}
            <div class="card" tabindex="0" role="button"
                 data-ar="القهوة المثلجة" data-en="Iced Coffee" data-jp="珈琲"
                 data-desc="قهوة باردة منعشة" data-price="17"
                 data-cat="المشروبات" data-cat-en="Drinks"
                 data-ing-ar="قهوة، ثلج" data-ing-en="Coffee, ice">
                <div class="photo"><span>珈琲</span></div>
                <div class="card-content">
                    <h4>القهوة المثلجة</h4>
                    <div class="english-name">Iced Coffee</div>
                    <p class="description">قهوة باردة منعشة</p>
                    <div class="price">17 SAR</div>
                    <span class="more">التفاصيل | Details ›</span>
                </div>
            </div>

            {{-- الكرت: البيانات داخل data-* وتطلع في النافذة لما تضغطين عليه --}}
            <div class="card" tabindex="0" role="button"
                 data-ar="عصير الليمون" data-en="Lemon Juice" data-jp="檸檬"
                 data-desc="عصير ليمون طازج" data-price="12"
                 data-cat="المشروبات" data-cat-en="Drinks"
                 data-ing-ar="ليمون، ماء، سكر" data-ing-en="Lemon, water, sugar">
                <div class="photo"><span>檸檬</span></div>
                <div class="card-content">
                    <h4>عصير الليمون</h4>
                    <div class="english-name">Lemon Juice</div>
                    <p class="description">عصير ليمون طازج</p>
                    <div class="price">12 SAR</div>
                    <span class="more">التفاصيل | Details ›</span>
                </div>
            </div>

        </div>
    </div>

</section>

<script>
    (function () {
        if (!document.documentElement.classList.contains('js-reveal')) return;

        var items = document.querySelectorAll('.menu .section-title, .menu .category-title, .menu .card');

        // تأخير بسيط بين كل كرت والثاني داخل نفس القسم
        document.querySelectorAll('.menu .products').forEach(function (group) {
            group.querySelectorAll('.card').forEach(function (card, i) {
                card.style.setProperty('--delay', (i * 0.12) + 's');
            });
        });

        if (!('IntersectionObserver' in window)) {
            items.forEach(function (el) { el.classList.add('in-view'); });
            return;
        }

        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in-view');
                    observer.unobserve(entry.target);   // يتحرك مرة وحدة بس
                }
            });
        }, { threshold: 0.15 });

        items.forEach(function (el) { observer.observe(el); });
    })();
</script>