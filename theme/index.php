<?php get_header(); ?>

<main class="flex-1 max-w-[1100px] mx-auto px-6 py-12 pb-20 w-full">

<?php
$all = new WP_Query([
    'post_type'      => 'post',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'orderby'        => 'date',
    'order'          => 'DESC',
]);

if (!$all->have_posts()) :
?>
  <p class="text-[#6B7A8D] text-center py-20 text-lg">Aucun article publié pour l'instant.</p>
<?php
else :
    $posts   = $all->posts;
    $featured = array_shift($posts);
    $older    = $posts;
    wp_reset_postdata();

    $feat_emoji = get_post_meta($featured->ID, 'article_emoji', true) ?: '📝';
    $feat_tags  = get_the_tags($featured->ID) ?: [];
    $feat_words = str_word_count(strip_tags($featured->post_content));
    $feat_read  = max(1, (int) ceil($feat_words / 200)) . ' min';
    $feat_text  = wp_trim_words(wp_strip_all_tags($featured->post_excerpt ?: $featured->post_content), 30);
?>

  <!-- Label "Dernier article" -->
  <div class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-[.08em] text-[#B8965A] mb-5">
    <span class="block w-6 h-0.5 bg-[#B8965A]"></span>
    Dernier article
  </div>

  <!-- Featured -->
  <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center mb-[72px]">
    <div>
      <?php if ($feat_tags) : ?>
      <div class="flex gap-2 flex-wrap mb-4">
        <?php foreach ($feat_tags as $tag) : ?>
          <span class="bg-[#EAF0F6] text-[#4A6FA5] text-xs font-semibold px-2.5 py-1 rounded-full">
            <?php echo esc_html($tag->name); ?>
          </span>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>

      <h1 class="text-[clamp(1.6rem,3vw,2.4rem)] font-extrabold leading-tight tracking-tight mb-4">
        <?php echo esc_html($featured->post_title); ?>
      </h1>
      <p class="text-base text-[#6B7A8D] leading-relaxed mb-6"><?php echo esc_html($feat_text); ?></p>
      <div class="flex items-center gap-4 text-[0.8rem] text-[#6B7A8D] mb-7">
        <span><i class="ph ph-calendar-blank"></i> <?php echo get_the_date('j F Y', $featured); ?></span>
        <span><i class="ph ph-timer"></i> <?php echo $feat_read; ?> de lecture</span>
      </div>
      <a href="<?php echo get_permalink($featured); ?>"
         class="inline-flex items-center gap-2 bg-[#2D3A4A] text-[#EDEAE4] px-6 py-3 rounded-xl
                font-bold text-[0.9rem] hover:opacity-80 transition-opacity no-underline">
        Lire l'article <i class="ph ph-arrow-right"></i>
      </a>
    </div>

    <?php $feat_thumb = get_the_post_thumbnail_url($featured->ID, 'large'); ?>
    <div class="rounded-xl overflow-hidden bg-[#D8D3CA] aspect-[4/3] flex items-center justify-center
                text-7xl order-first md:order-last">
      <?php if ($feat_thumb) : ?>
        <img src="<?php echo esc_url($feat_thumb); ?>"
             alt="<?php echo esc_attr($featured->post_title); ?>"
             class="w-full h-full object-cover">
      <?php else : ?>
        <?php echo $feat_emoji; ?>
      <?php endif; ?>
    </div>
  </div>

  <?php if (!empty($older)) : ?>
  <!-- Section articles précédents -->
  <div class="flex items-center gap-3 text-xs font-bold uppercase tracking-[.1em] text-[#6B7A8D] mb-6">
    Articles précédents
    <span class="flex-1 h-px bg-[#D8D3CA]"></span>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php foreach ($older as $post) :
        $emoji     = get_post_meta($post->ID, 'article_emoji', true) ?: '📝';
        $tags      = get_the_tags($post->ID) ?: [];
        $words     = str_word_count(strip_tags($post->post_content));
        $read_time = max(1, (int) ceil($words / 200)) . ' min';
        $excerpt   = wp_trim_words(wp_strip_all_tags($post->post_excerpt ?: $post->post_content), 20);
    ?>
    <a href="<?php echo get_permalink($post); ?>"
       class="bg-white rounded-xl shadow-[0_2px_16px_rgba(45,58,74,.08)] overflow-hidden flex flex-col
              hover:-translate-y-1 hover:shadow-[0_8px_32px_rgba(45,58,74,.13)] transition-all duration-200
              no-underline text-[#2D3A4A]">
      <?php $thumb = get_the_post_thumbnail_url($post->ID, 'medium_large'); ?>
      <div class="h-[180px] bg-[#D8D3CA] flex items-center justify-center text-[3.5rem] overflow-hidden">
        <?php if ($thumb) : ?>
          <img src="<?php echo esc_url($thumb); ?>"
               alt="<?php echo esc_attr($post->post_title); ?>"
               class="w-full h-full object-cover">
        <?php else : ?>
          <?php echo $emoji; ?>
        <?php endif; ?>
      </div>
      <div class="p-5 flex flex-col flex-1">
        <?php if ($tags) : ?>
        <div class="flex gap-1.5 flex-wrap mb-2.5">
          <?php foreach ($tags as $tag) : ?>
            <span class="bg-[#EAF0F6] text-[#4A6FA5] text-xs font-semibold px-2.5 py-1 rounded-full">
              <?php echo esc_html($tag->name); ?>
            </span>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <div class="text-base font-bold leading-snug mb-2"><?php echo esc_html($post->post_title); ?></div>
        <div class="text-[0.85rem] text-[#6B7A8D] leading-relaxed flex-1 mb-4">
          <?php echo esc_html($excerpt); ?>
        </div>
        <div class="flex justify-between text-[0.78rem] text-[#6B7A8D]">
          <span><?php echo get_the_date('j F Y', $post); ?></span>
          <span><?php echo $read_time; ?></span>
        </div>
      </div>
    </a>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

<?php endif; ?>
</main>

<?php get_footer(); ?>
