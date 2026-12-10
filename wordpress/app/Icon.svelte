<script>
  /** The icons of the site, drawn like @lucide/svelte's own Icon. */
  let { icon, size = 24, strokeWidth = 2, color = 'currentColor', fill = 'none', class: name = '' } = $props()
</script>

<svg xmlns="http://www.w3.org/2000/svg" width={size} height={size} viewBox="0 0 24 24" {fill} stroke={color} stroke-width={strokeWidth} stroke-linecap="round" stroke-linejoin="round" class={`lucide lucide-${icon.name} ${name}`} aria-hidden="true">
  {#each icon.node as node}
    <svelte:element this={node[0]} xmlns="http://www.w3.org/2000/svg" {...node[1]} />
  {/each}
</svg>
