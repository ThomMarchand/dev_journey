<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>
<body <?php body_class('bg-[#EDEAE4] text-[#2D3A4A] min-h-screen flex flex-col font-sans antialiased'); ?>>
<?php wp_body_open(); ?>

<header class="bg-[#EDEAE4] border-b border-[#D8D3CA] sticky top-0 z-[100]">
  <div class="max-w-[1100px] mx-auto px-6 h-16 flex items-center justify-between">

    <a href="<?php echo esc_url(home_url('/')); ?>"
       class="flex items-center gap-2.5 font-extrabold text-base tracking-tight text-[#2D3A4A] no-underline">
      <div class="w-[38px] h-[38px] rounded-[10px] bg-[#2D3A4A] text-[#EDEAE4] text-xs font-extrabold
                  flex items-center justify-center shrink-0">TM</div>
      Thomas Marchand
    </a>

    <nav class="flex gap-2 items-center">
      <a href="<?php echo esc_url(home_url('/')); ?>"
         class="px-4 py-1.5 rounded-lg text-sm font-medium text-[#6B7A8D]
                hover:bg-[#D8D3CA] hover:text-[#2D3A4A] transition-colors no-underline">
        Articles
      </a>
      <a href="https://thomasmarchand.fr" target="_blank" rel="noopener"
         class="px-4 py-1.5 rounded-lg text-sm font-medium text-[#6B7A8D]
                hover:bg-[#D8D3CA] hover:text-[#2D3A4A] transition-colors no-underline">
        À propos
      </a>
      <a href="mailto:contact@thomasmarchand.fr"
         class="bg-[#2D3A4A] text-[#EDEAE4] px-[18px] py-2 rounded-lg text-sm font-semibold
                hover:opacity-85 transition-opacity no-underline">
        Contact <i class="ph ph-arrow-right"></i>
      </a>
    </nav>

  </div>
</header>
