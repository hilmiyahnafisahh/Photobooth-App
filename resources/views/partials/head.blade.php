<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" type="image/svg+xml" href="{{ asset('images/eventbooth-icon.svg') }}">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Pacifico&family=Space+Grotesk:wght@500;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = { theme: { extend: {
  colors: { maroon: { 950:'#380404', 900:'#610202', 800:'#800000', 700:'#b31116' }, cream:'#f8ede7', blush:'#f0c6c2', rose:'#e48989', lime:'#d4f53c', mustard:'#d4f53c', sand:'#fde7b0', slate:{DEFAULT:'#4f5d7a', soft:'#dfe5f0'} },
  fontFamily: { sans:['Poppins','sans-serif'], script:['Pacifico','cursive'], mono:['"JetBrains Mono"','monospace'] },
  boxShadow: { pop:'6px 6px 0 0 #380404', popsm:'3px 3px 0 0 #380404' }
}}}
</script>
<style>
  [x-cloak]{display:none!important}
  .checker{background-image:linear-gradient(45deg,#380404 25%,transparent 25%,transparent 75%,#380404 75%),linear-gradient(45deg,#380404 25%,transparent 25%,transparent 75%,#380404 75%);background-size:28px 28px;background-position:0 0,14px 14px}
  .dots{background-image:radial-gradient(#e48989 1.4px,transparent 1.4px);background-size:22px 22px}
  .panel{background:#fff;border:3px solid #380404;border-radius:28px;box-shadow:8px 8px 0 0 #380404}
  .btn{display:inline-flex;align-items:center;justify-content:center;gap:.6rem;border:3px solid #380404;border-radius:999px;font-weight:800;box-shadow:4px 4px 0 0 #380404;transition:.12s}
  .btn:hover{transform:translate(-1px,-1px);box-shadow:6px 6px 0 0 #380404}
  .btn:active{transform:translate(3px,3px);box-shadow:1px 1px 0 0 #380404}
  .btn:disabled{opacity:.45;pointer-events:none}
</style>
