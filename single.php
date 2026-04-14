<?php get_header(); ?>
    <main>
<div class="inner">
        <div class="breadcrumbs" typeof="BreadcrumbList" vocab="https://schema.org/">
  <?php if(function_exists('bcn_display'))
  {
     bcn_display();
  }?>
</div>
            <div class="single-grid">
                <div class="single-pc-whole-body">
                    <?php if (have_posts()): ?><!-- もし、記事が1件以上あったら-->
                    <?php while (have_posts()): the_post(); ?>
                        <!-- 記事の表示条件で繰り返す（※個別投稿ページの場合は、1回）-->
                    <section class="single-whole-body">
                        <h2>
                            <?php the_title(); ?>
                        </h2>
                         <?php the_content(); ?><!-- 記事の内容 -->
                         <div class="tag">
                        <?php the_tags('<ul><li>', '</li><li>', '</li></ul>'); ?> <!-- 記事のタグを<ul><li>で表示 -->
                    </div>
                    </section>
                    <?php endwhile; ?> <!-- 繰り返し終了 -->
                <?php endif; ?> <!-- if文終了。-->

                <?php
                the_post_navigation( array(
                  'next_text' => 'NEXT: %title',
                  'prev_text' => 'PREV: %title',
                ) );
                ?>
                <!-- 前後のナビゲーション終了 -->

                <!-- コメント開始 -->
                <section class="comment-area">
                  <?php comments_template(); ?>
                </section>
                <!-- コメント終了 -->
                </div>
                <div class="single-pc-categories">
                    <?php get_sidebar(); ?>
                </div>
            </div>
        </div>

    </main>
    <?php get_footer(); ?>
    <!-- <script src="https://code.jquery.com/jquery-3.7.1.js"
        integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <script src="./js/script.js"></script> -->

    <!-- jQueryを使うのであれば、最初に読み込む -->
    <script src="./js/jquery-3.7.0.js"></script>

    <!-- jsファイルはここに読み込む -->
    <script src="https://code.jquery.com/jquery-3.7.1.js"
        integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <script src="./js/script.js"></script>

    <script>
document.addEventListener("DOMContentLoaded", function() {
  const toggle = document.getElementById("menu-toggle");
  const menu = document.querySelector(".global");
  const links = menu.querySelectorAll("a");

  // Toggle menu when hamburger is clicked
  toggle.addEventListener("click", function(e) {
    menu.classList.toggle("show");
    e.stopPropagation(); // prevent this click from triggering document click
  });

  // Close menu when a link is clicked
  links.forEach(link => {
    link.addEventListener("click", () => {
      menu.classList.remove("show");
    });
  });

  // Close menu when clicking outside
  document.addEventListener("click", function(e) {
    if (!menu.contains(e.target) && !toggle.contains(e.target)) {
      menu.classList.remove("show");
    }
  });
});


</script>

<script>
document.addEventListener("DOMContentLoaded", function() {
  const btn = document.querySelector(".toggle-btn");
  const container = document.querySelector(".categories-list");

  if (btn && container) {
    btn.addEventListener("click", function() {
      container.classList.toggle("expanded");
      btn.textContent = container.classList.contains("expanded") ? "Show less" : "Show more";
    });
  }
});
</script>
