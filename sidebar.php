<section class="categories-about">
    <?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
    <?php dynamic_sidebar( 'sidebar-1' ); ?>
<?php endif; ?>
                    <div class="pc-categories">
                        <article class="categories ">
                            <h2>-CATEGORIES-</h2>
<div class="categories-list">

                                <ul >
    <?php
      $args = array(
        'title_li' => '',
        'depth'=> 1,
        'show_count' => 1,
    );
    wp_list_categories($args); ?>
    </ul>
</div>
<button class="toggle-btn">Show more</button>
                        </article>
                        <article class="about">
                            <h2 id="about-place">-PROFILE-</h2>
                            <a href="https://octopus-7291.hippy.jp/blog/?p=2177">
                            <div class="profile">
                                <img src="/blog/wp-content/themes/05_blog/image/header.png" alt="profile-pic"></div></a>
                            <h3>Trident Computer College<br>Webデザイン学科</h3>
                            <p>ウェブデザインを楽しく勉強中です！<br>
                                このブログで作品を少しずつアップしていきます</p>
                                <div class="sns" id="sns-place">
                            <a href="https://www.instagram.com/shynnyyyyyy?"><i class="fa-brands fa-instagram"></i></a>
                            <a href=""><i class="fa-brands fa-x-twitter"></i></a>
                        </div>

                        </article>

                    </div>
                </section>

                <a href="<?php echo get_permalink( get_page_by_path( 'profile' ) ); ?>">
