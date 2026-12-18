<div class="journey-spine" aria-hidden="true">
  <svg id="journey-svg" viewBox="0 0 1000 6800" preserveAspectRatio="none" fill="none">
    <defs>
      <linearGradient id="journeyGoldGrad" x1="0%" y1="0%" x2="0%" y2="100%">
        <stop offset="0%" stop-color="#FFE9A8" />
        <stop offset="35%" stop-color="#E8CC84" />
        <stop offset="75%" stop-color="#C9A24A" />
        <stop offset="100%" stop-color="#FFE9A8" />
      </linearGradient>
      <filter id="goldenBrush" x="-15%" y="-5%" width="130%" height="110%">
        <feTurbulence type="fractalNoise" baseFrequency="0.025" numOctaves="3" result="noise" />
        <feDisplacementMap in="SourceGraphic" in2="noise" scale="7" xChannelSelector="R" yChannelSelector="G" />
      </filter>
    </defs>

    <!-- Soft golden aura stroke -->
    <path
      id="journey-path-glow"
      d="M 500 0 C 660 280, 780 540, 500 840 C 210 1150, 220 1440, 500 1720 C 780 1980, 760 2320, 500 2640 C 260 2920, 380 3180, 500 3400 C 660 3680, 780 3940, 500 4240 C 210 4550, 220 4840, 500 5120 C 780 5380, 760 5720, 500 6040 C 260 6320, 380 6580, 500 6800"
      stroke="#FFE9A8"
      stroke-opacity="0.32"
      stroke-width="16"
      stroke-linecap="round"
    />

    <!-- Hand-drawn painterly golden S-curve -->
    <path
      id="journey-path"
      d="M 500 0 C 660 280, 780 540, 500 840 C 210 1150, 220 1440, 500 1720 C 780 1980, 760 2320, 500 2640 C 260 2920, 380 3180, 500 3400 C 660 3680, 780 3940, 500 4240 C 210 4550, 220 4840, 500 5120 C 780 5380, 760 5720, 500 6040 C 260 6320, 380 6580, 500 6800"
      stroke="url(#journeyGoldGrad)"
      stroke-width="4.5"
      stroke-linecap="round"
      filter="url(#goldenBrush)"
    />
  </svg>

  <img
    id="traveler"
    src="<?php echo esc_url( \TahfeezPath\Theme\media_url( 'traveler', 'assets/characters/traveler.webp' ) ); ?>"
    alt=""
    width="144"
    height="144"
    loading="lazy"
  />
</div>
