<?php get_header(); ?>

<main class="flex-1 max-w-[1100px] mx-auto px-6 py-12 pb-20 w-full">
  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

      <a href="<?php echo esc_url(home_url('/')); ?>"
        class="inline-flex items-center gap-2 text-[#6B7A8D] text-sm font-medium mb-8
            hover:text-[#2D3A4A] transition-colors no-underline">
        <i class="ph ph-arrow-left"></i> Retour aux articles
      </a>

      <!-- Header article -->
      <div class="max-w-[740px] mb-10">
        <?php $tags = get_the_tags();
        if ($tags) : ?>
          <div class="flex gap-2 flex-wrap mb-4">
            <?php foreach ($tags as $tag) : ?>
              <span class="bg-[#EAF0F6] text-[#4A6FA5] text-xs font-semibold px-2.5 py-1 rounded-full">
                <?php echo esc_html($tag->name); ?>
              </span>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <h1 class="text-[clamp(1.8rem,4vw,2.8rem)] font-extrabold leading-tight tracking-tight mb-4">
          <?php the_title(); ?>
        </h1>
        <div class="flex flex-wrap gap-5 text-[#6B7A8D] text-[0.85rem] mb-8">
          <span><i class="ph ph-calendar-blank"></i> <?php echo get_the_date('j F Y'); ?></span>
          <span><i class="ph ph-timer"></i> <?php echo thomas_blog_read_time(); ?> de lecture</span>
          <span><i class="ph ph-pencil-simple"></i> Thomas Marchand</span>
        </div>
      </div>

      <!-- Hero -->
      <?php $hero_thumb = get_the_post_thumbnail_url(get_the_ID(), 'full'); ?>
      <div class="w-full max-w-[900px] h-[320px] bg-[#D8D3CA] rounded-xl overflow-hidden flex items-center justify-center
              text-[6rem] mb-12">
        <?php if ($hero_thumb) : ?>
          <img src="<?php echo esc_url($hero_thumb); ?>"
            alt="<?php echo esc_attr(get_the_title()); ?>"
            class="w-full h-full object-cover">
        <?php else : ?>
          <?php echo get_post_meta(get_the_ID(), 'article_emoji', true) ?: '📝'; ?>
        <?php endif; ?>
      </div>

      <!-- Contenu Markdown rendu -->
      <div class="max-w-[740px] prose prose-neutral
              prose-h2:font-extrabold prose-h2:tracking-tight prose-h2:text-[#2D3A4A]
              prose-h3:font-bold prose-h3:text-[#2D3A4A]
              prose-p:text-[#2D3A4A] prose-p:leading-[1.8]
              prose-li:text-[#2D3A4A] prose-li:leading-[1.8]
              prose-a:text-[#4A6FA5] prose-a:no-underline hover:prose-a:underline">
        <?php the_content(); ?>
      </div>

      <!-- Articles similaires -->
      <?php
      $related_args = [
        'post_type'      => 'post',
        'post_status'    => 'publish',
        'posts_per_page' => 2,
        'post__not_in'   => [get_the_ID()],
        'orderby'        => 'rand',
      ];
      if ($tags) {
        $related_args['tag__in'] = array_map(fn($t) => $t->term_id, $tags);
      }
      $related = new WP_Query($related_args);
      ?>

      <?php if ($related->have_posts()) : ?>
        <div class="mt-16 pt-10 border-t border-[#D8D3CA] max-w-[900px]">
          <h3 class="text-lg font-bold mb-6">Articles similaires</h3>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <?php while ($related->have_posts()) : $related->the_post();
              $emoji     = get_post_meta(get_the_ID(), 'article_emoji', true) ?: '📝';
              $rtags     = get_the_tags() ?: [];
            ?>
              <a href="<?php the_permalink(); ?>"
                class="bg-white rounded-xl shadow-[0_2px_16px_rgba(45,58,74,.08)] overflow-hidden flex flex-col
                hover:-translate-y-1 hover:shadow-[0_8px_32px_rgba(45,58,74,.13)] transition-all duration-200
                no-underline text-[#2D3A4A]">
                <?php $rthumb = get_the_post_thumbnail_url(get_the_ID(), 'medium_large'); ?>
                <div class="h-[180px] bg-[#D8D3CA] flex items-center justify-center text-[3.5rem] overflow-hidden">
                  <?php if ($rthumb) : ?>
                    <img src="<?php echo esc_url($rthumb); ?>"
                      alt="<?php echo esc_attr(get_the_title()); ?>"
                      class="w-full h-full object-cover">
                  <?php else : ?>
                    <?php echo $emoji; ?>
                  <?php endif; ?>
                </div>
                <div class="p-5 flex flex-col flex-1">
                  <?php if ($rtags) : ?>
                    <div class="flex gap-1.5 flex-wrap mb-2.5">
                      <?php foreach ($rtags as $tag) : ?>
                        <span class="bg-[#EAF0F6] text-[#4A6FA5] text-xs font-semibold px-2.5 py-1 rounded-full">
                          <?php echo esc_html($tag->name); ?>
                        </span>
                      <?php endforeach; ?>
                    </div>
                  <?php endif; ?>
                  <div class="text-base font-bold leading-snug mb-2"><?php the_title(); ?></div>
                  <div class="flex justify-between text-[0.78rem] text-[#6B7A8D] mt-auto pt-4">
                    <span><?php echo get_the_date('j F Y'); ?></span>
                    <span><?php echo thomas_blog_read_time(); ?></span>
                  </div>
                </div>
              </a>
            <?php endwhile;
            wp_reset_postdata(); ?>
          </div>
        </div>
      <?php endif; ?>

  <?php endwhile;
  endif; ?>
</main>

<?php get_footer(); ?>