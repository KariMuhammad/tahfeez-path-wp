<!-- Preloader Curtain -->
<div id="preloader" class="preloader" aria-hidden="true">
  <div class="preloader__mark">
    <svg class="preloader__svg" viewBox="0 0 120 128" fill="none">
      <path
        id="preloader-arch"
        d="M60 10C34 28 20 48 20 76v28h80V76C100 48 86 28 60 10Z"
        stroke="#C9A24A"
        stroke-width="2.5"
        stroke-linecap="round"
        stroke-linejoin="round"
      />
      <g id="preloader-star" transform="translate(60 34)">
        <rect x="-7" y="-7" width="14" height="14" rx="1" fill="#E8CC84" />
        <rect x="-7" y="-7" width="14" height="14" rx="1" transform="rotate(45)" fill="#E8CC84" />
        <circle cx="0" cy="0" r="2.8" fill="#04100C" />
      </g>
      <path
        id="preloader-path"
        d="M44 102C49 88 73 83 70 70C67 59 50 58 55 46"
        stroke="#FFE9A8"
        stroke-width="4"
        stroke-linecap="round"
      />
    </svg>
    <p class="preloader__label"><?php echo esc_html( \TahfeezPath\Theme\copy_text( 'brand_name' ) ); ?></p>
  </div>
</div>
