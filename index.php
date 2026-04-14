

    <?php get_header(); ?>
    <main>

        <section class="mainvisual">
            <div class="inner">
                <h2>『可愛く、楽しく、マイブログ』</h2>
            </div>
        </section>

        <div class="inner">
            <div class="whole-body">
                <section class="blog">
                   <h2 class="archive-title">-BLOG-</h2>
                    <div class="posts">


<?php if (have_posts()): //もし1件以上記事があったら ?>
<?php while (have_posts()): //記事がある間は繰り返す
the_post(); //次の記事のデータをセットする?>
<?php
                $cat = get_the_category(); // カテゴリの配列を返すテンプレートタグ
                $catslug = $cat[0]->slug; // カテゴリslugの変数
                $cat_name = $cat[0]->name; // カテゴリ名の変数
                ?>
                <!--1記事め開始-->
<!--1記事め開始-->
                        <article id="post-<?php the_ID(); ?>" <?php post_class("post-box box-link"); ?>>

                                <div class="post-grid">

                                    <div class="tag-box">

                                        <div class="img-box">
                                            <a href="<?php the_permalink(); ?>">
                                            <?php if(has_post_thumbnail()): ?> <!-- もしアイキャッチ画像があるのであれば、 -->
                                        <?php the_post_thumbnail('thumbnail'); ?>
                                    <?php else: ?> <!--アイキャッチ画像がない場合は、デフォルトの画像を表示-->
                                        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/image/nature.png" alt="デフォルトのアイキャッチ画像" />
                                    <?php endif; ?>
                                    </a>
                                        </div>
                                        <!-- <p class="tags">名古屋駅周辺探索</p> -->
                                         <p class="category-tag"><?php the_category(','); ?></p>


                                    </div>
                                    <a href="<?php the_permalink(); ?>">
                                    <div class="about-body">
                                        <h3><?php echo wp_trim_words( get_the_title(), 8, '…' ); ?></h3>
                                       <p class="post-p"><?php echo wp_trim_words( get_the_content(), 10, '…' ); ?></p>
                                        <time datetime="<?php the_time('Y-m-d'); ?>"><?php the_time('Y年m月d日'); ?></time>
                                    </div>
                                    </a>
                                </div>

                            </article>
<!--1記事め終了-->
<!--1記事め終了-->
            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
        <?php endif; ?>
                        <!-- <div class="nums">
                            <p><a href="./index.html">1</a></p>
                            <p><a href="./index.html">2</a></p>
                            <p><a href="./index.html">3</a></p>
                        </div> -->
                        <!--ページネーション開始-->
<?php the_posts_pagination(); ?>
<!--ページネーション終了-->
                    </div>

                </section>
                <?php get_sidebar(); ?>

            </div>
        </div>
    </main>
<?php get_footer(); ?>
    <!-- jQueryを使うのであれば、最初に読み込む -->
    <!-- <script src="./js/jquery-3.7.0.js"></script> -->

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


</body>

</html>