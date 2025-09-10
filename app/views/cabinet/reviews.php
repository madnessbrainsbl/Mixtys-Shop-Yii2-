<?php


use app\models\Products;
use app\models\Review;
use app\models\Wishlist;
use kartik\rating\StarRating;
use yii\bolt\models\Setting;
use yii\bolt\helpers\Image;
use yii\bootstrap\ActiveForm;
use yii\bootstrap\Html;

?>

<div id="shopify-section-acc_heading" class="shopify-section page_section_heading">
    <div class="page-head tc pr oh page_head_acc_heading">
        <div class="container pr z_100">
            <h1 class="tu mb__10 cw">Мой аккаунт</h1>
        </div>
    </div>
    <style data-shopify="">.page_head_acc_heading {padding: 13px 0}@media (min-width: 768px){.page_head_acc_heading {padding: 22px 0} }
        .page_head_acc_heading:before {
            background-color: #000000;opacity: 0.0
        }.page_head_acc_heading .parallax-inner {
             background-repeat: no-repeat;
             background-size: cover;
             background-attachment: scroll;
             background-position: center center;
         }
    </style>
</div>
<div class="container mt__60 mb__60">
    <div class="row">
        <div class="col-12 col-md-3 sp-myaccount-sidebar is_sticky_sidebar">
            <nav class="sp-myaccount-nav mb__30 theiaStickySidebar">
                <ul class="ul_none is_sticky_inner">
                    <li class="sp-myaccount-nav-link sp-myaccount-nav-link--dashboard">
                        <a class="js_add_ld" href="/profile">Аккаунт</a>
                    </li>
                    <li class="sp-myaccount-nav-link sp-myaccount-nav-link--dashboard">
                        <a class="js_add_ld" href="/history">История заказов</a>
                    </li>
                    <li class="sp-myaccount-nav-link sp-myaccount-nav-link--dashboard is-active pe_none">
                        <a class="js_add_ld" href="/reviews">Отзывы</a>
                    </li>
                    <li class="sp-myaccount-nav-link sp-myaccount-nav-link--dashboard">
                        <a class="js_add_ld" href="/returned-products">Возврат товаров</a>
                    </li>
                    <li class="sp-myaccount-nav-link sp-myaccount-nav-link--wishlist"><a class="js_link_wis" href="/wishlist">Подборки товаров (<span class="jswcount ssw-counter-fave-menu ssw-hide"><?=(int)sizeof(Wishlist::list())?></span>)</a></li>
                    <li class="sp-myaccount-nav-link sp-myaccount-nav-link--rewards">
                        <a href="/reward">Бонусная программа</a>
                    </li>
                    <li class="sp-myaccount-nav-link sp-myaccount-nav-link--customer-logout">
                        <a class="js_add_ld" href="/logout" data-no-instant="">Выйти</a>
                    </li>
                </ul>
            </nav>
        </div>
        <div class="col-12 col-md-9 sp-myaccount-content is_sticky_content">
            <div class="theiaStickySidebar">
                <p><strong>Отзывы</strong></p>

                <div class="row">

                    <?php if (!empty($reviews)): ?>
                        <?php foreach ($reviews as $review): ?>
                            <?php
                            $product = Products::findOne($review->product_id);
                            if (!$product) continue;
                            ?>

                            <div class="col-lg-12 mb-4">
                                <div class="card">
                                    <div class="card-body d-flex">
                                        <div class="col-lg-2">
                                            <div class="product_image">
                                                <a href="/shop/<?= $review->product_id ?>">
                                                    <img src="<?= $product->image ?>" alt="img" width="100">
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-lg-10">
                                            <div class="product_info">
                                                <span class="<?= $review->status ? 'text-success' : 'text-danger' ?>">
                                                    <?= $review->status ? 'Опубликован' : 'Выключенный' ?>
                                                </span>
                                                <a href="/shop/<?= $review->product_id ?>">
                                                    <h5><?= $product->name ?></h5>
                                                </a>

                                                <p class="card-text m-0 mr-2">
                                                    <?php
                                                    $formatter = new IntlDateFormatter('ru_RU', IntlDateFormatter::LONG, IntlDateFormatter::NONE);
                                                    $date = new DateTime($review->created_at);
                                                    echo $formatter->format($date);
                                                    ?>
                                                </p>
                                                <p style="font-weight: 400; color: #000;"><?= $review->review_text ?></p>
                                                <div class="rating">
                                                    <div class="rating">
                                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                                            <span class="star <?= ($review->rating >= $i) ? 'active' : '' ?>" data-value="<?= $i ?>">&#9733;</span>
                                                        <?php endfor; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>


                </div>




            </div>
        </div>
    </div>
</div>

<!-- Modal and Overlay -->
<div class="overlay" id="overlay"></div>
<div class="modal" id="feedbackModal">
    <div class="d-flex justify-content-between align-items-center">
        <h2>ОСТАВИТЬ ОТЗЫВ</h2>
        <a id="closeModalBtn" href="#">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M8 8.00012L15.9999 16" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M8.00012 16L16 8.00012" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </a>
    </div>
    <div class="rating">
        <span class="star" data-value="1">&#9733;</span>
        <span class="star" data-value="2">&#9733;</span>
        <span class="star" data-value="3">&#9733;</span>
        <span class="star" data-value="4">&#9733;</span>
        <span class="star" data-value="5">&#9733;</span>
    </div>
    <textarea id="reviewText" placeholder="Текст отзыва"></textarea>
    <button id="submitBtn">Отправить</button>
</div>



<style>
    .rating {
        font-size: 24px;
        color: #ccc; /* Default rang - kulrang */
    }

    .star {
        cursor: pointer;
        transition: color 0.3s;
    }

    .star.active {
        color: gold; /* Tanlangan yulduzlar sariq bo‘ladi */
    }

    .rating {
        display: flex;
        margin-bottom: 20px;
    }
    .star {
        font-size: 24px;
        color: grey;
        cursor: pointer;
        margin: 0 5px;
    }
    .star.selected {
        color: gold;
    }
    .modal {
        display: none; /* Modal boshlang'ich holatda yashirin */
        position: fixed;
        top: 50%;
        left: 50%;
        width: 60%;
        height: 60%;
        transform: translate(-50%, -50%);
        background-color: white;
        padding: 20px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        z-index: 1000; /* Modalni boshqa elementlardan ustun qilish */
    }

    .overlay {
        display: none; /* Overlay boshlang'ich holatda yashirin */
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 999; /* Overlayni modal ostida qilish */
    }
    #submitBtn {
        width: 100%;
    }
    .sp-myaccount-content .return_btn {
        border: 2px solid #000000;
        padding: 10px 15px;
        border-radius: 40px;
        font-weight: 700;
        margin-left: 20px;
    }
    .product_actions {
        margin-top: 20px;
    }
    .sp-myaccount-content .product_actions .return_btn {
        margin-left: 0;
    }
    .sp-myaccount-content .return_btn:hover {
        background-color: #000;
        color: #fff;
    }
    .brand {
        font-size: 10px;
        margin: 20px 0 10px 0;
    }
    .product__name {
        font-size: 12px;
        color: #000;
        font-weight: 500;
    }
</style>



<script>
    window.onload = function () {
        console.log("Page fully loaded");

        const modal = document.getElementById("feedbackModal");
        const overlay = document.getElementById("overlay");
        const closeModalBtn = document.getElementById("closeModalBtn");
        const reviewText = document.getElementById("reviewText");
        const submitBtn = document.getElementById("submitBtn");
        let selectedRating = 0;
        let currentProductId = null;

        function openModal() {
            modal.style.display = "block";
            overlay.style.display = "block";
        }

        function closeModal() {
            modal.style.display = "none";
            overlay.style.display = "none";
            reviewText.value = "";
            selectedRating = 0;
            document.querySelectorAll(".star").forEach(star => star.classList.remove("selected"));
        }

        // Modalni ochish va mahsulot ID’sini saqlash
        document.querySelectorAll(".openModalBtn").forEach(button => {
            button.addEventListener("click", function () {
                currentProductId = this.getAttribute("data-id"); // Mahsulot ID’sini olish
                console.log("Product ID:", currentProductId); // Konsolga chiqarish
                openModal();
            });
        });

        // Modalni yopish
        closeModalBtn.addEventListener("click", function () {
            closeModal();
        });

        overlay.addEventListener("click", function () {
            closeModal();
        });

        // Yulduzcha tanlash
        document.querySelectorAll(".star").forEach(star => {
            star.addEventListener("click", function () {
                selectedRating = this.getAttribute("data-value");
                document.querySelectorAll(".star").forEach(s => s.classList.remove("selected"));
                for (let i = 0; i < selectedRating; i++) {
                    document.querySelectorAll(".star")[i].classList.add("selected");
                }
            });
        });

        // Sharhni yuborish
        submitBtn.addEventListener("click", function () {
            const reviewTextValue = reviewText.value;

            if (!selectedRating || !reviewTextValue.trim()) {
                alert("Пожалуйста, выберите рейтинг и напишите отзыв.");
                return;
            }

            fetch("/review/save", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({
                    product_id: currentProductId,
                    rating: selectedRating,
                    review_text: reviewTextValue
                })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert("Отзыв успешно добавлен!");
                        closeModal();
                    } else {
                        alert("Ошибка: " + JSON.stringify(data.errors));
                    }
                })
                .catch(error => console.error("Ошибка:", error));
        });
    };
</script>




