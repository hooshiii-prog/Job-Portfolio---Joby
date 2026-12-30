@php
  $fam = fn($n) => 'family=' . str_replace(' ', '+', $n) . ':wght@400;700';
  $fontUrl = 'https://fonts.googleapis.com/css2?' . $fam($p['fonts']['heading']) . '&' . $fam($p['fonts']['body']) . '&display=swap';
  $isSet = fn ($u) => !empty($u) && !str_contains($u, 'YOUR-');
  $linksOf = function ($pr) use ($isSet) {
      $out = [];
      if ($isSet($pr['github'] ?? null)) { $out[] = ['GitHub repo', $pr['github']]; }
      return array_merge($out, $pr['links'] ?? []);
  };
  $resumeOk = !empty($p['resume']) && is_file(public_path($p['resume']));
  $resumeName = \Illuminate\Support\Str::slug($p['name']) . '-resume.pdf';
  $logo = fn ($t) => isset($t['devicon'])
      ? 'https://cdn.jsdelivr.net/gh/devicons/devicon@v2.16.0/icons/' . $t['devicon'] . '/' . $t['devicon'] . '-' . ($t['variant'] ?? 'original') . '.svg'
      : 'https://cdn.jsdelivr.net/npm/simple-icons@15.0.0/icons/' . $t['simple'] . '.svg';
  $labels = ['web' => 'Web app', 'mobile' => 'Mobile app', 'desktop' => 'Desktop app'];
  $popup = collect($p['projects'])->map(function ($pr) use ($labels, $linksOf) {
      $shots = collect($pr['gallery'] ?? [])->filter(fn ($g) => file_exists(public_path($g[0])))
          ->map(fn ($g) => ['src' => asset($g[0]), 'caption' => $g[1] ?? ''])->values();
      return [
          'title' => $pr['title'], 'type' => $labels[$pr['type'] ?? 'web'] ?? 'Project', 'status' => $pr['status'] ?? null,
          'description' => $pr['description'], 'features' => $pr['features'] ?? [], 'stack' => $pr['stack'],
          'links' => $linksOf($pr), 'shots' => $shots,
      ];
  })->values();
@endphp
<!DOCTYPE html>
<html lang="en" data-motion="{{ ($p['respect_reduced_motion'] ?? false) ? 'respect' : 'full' }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $p['name'] }} · {{ $p['title'] }}</title>
<meta name="description" content="{{ $p['tagline'] }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="{{ $fontUrl }}" rel="stylesheet">
<style>
:root{
  --font-head:"{{ $p['fonts']['heading'] }}",system-ui,sans-serif;
  --font-body:"{{ $p['fonts']['body'] }}",system-ui,sans-serif;
  --bg:#000;--ink:#fff;--muted:#a3a3a3;--line:#262626;--panel:#0b0b0b;color-scheme:dark
}
*{box-sizing:border-box}
html{scroll-behavior:smooth;-webkit-text-size-adjust:100%;font-size:clamp({{ (int) ($p['min_font_px'] ?? 9) }}px,calc(100vw / 62),16px)}
html,body{max-width:100%;overflow-x:clip}
body{margin:0;background:var(--bg);color:var(--ink);font:400 1.05rem/1.65 var(--font-body)}
h1,h2,h3{font-family:var(--font-head);line-height:1.1;margin:0;font-weight:700}
a{color:inherit}
:focus-visible{outline:3px solid #fff;outline-offset:3px}
.wrap{max-width:62rem;margin:0 auto;padding:0 1.5rem}

/* buttons: white and black */
.btn{display:inline-block;padding:.8rem 1.5rem;border-radius:.5rem;background:#fff;color:#000;border:1.5px solid #fff;text-decoration:none;font:inherit;font-weight:700;cursor:pointer;transition:background .2s,color .2s,transform .2s}
.btn:hover{background:#000;color:#fff;transform:translateY(-2px)}
.btn.ghost{background:#000;color:#fff}
.btn.ghost:hover{background:#fff;color:#000}
.btn.sm{padding:.45rem 1rem;font-size:.9rem}

/* hero */
.hero{padding:6rem 1.5rem 5rem;display:flex;align-items:center;justify-content:space-between;gap:2rem;flex-wrap:nowrap}
.hero-text{flex:1 1 55%;min-width:0}
.hero h1{font-size:min(5.6rem,10vw);letter-spacing:-.03em}
.role{font-size:1.25rem;color:#fff;margin:1.25rem 0 .5rem;font-weight:700}
.hero p.tag{max-width:34rem;color:var(--muted);margin:0 0 2rem}
.hero-photo{flex:0 1 38%;margin:0}
.hero-photo img{position:relative;display:block;width:100%;height:auto;animation:float 6s ease-in-out infinite}
.photo-missing{border:1.5px dashed #444;border-radius:1rem;aspect-ratio:4/5;display:grid;place-items:center;text-align:center;color:var(--muted);padding:1rem}
@keyframes float{50%{transform:translateY(-10px)}}

/* ambient idle loop + scroll parallax */
.ambient{position:fixed;inset:0;overflow:hidden;pointer-events:none;z-index:-1}
.orb{position:absolute;border-radius:50%;filter:blur(70px);opacity:.10;transform:translate3d(0,var(--py,0px),0)}
.orb i{display:block;width:100%;height:100%;border-radius:50%;background:#fff;animation:drift 14s ease-in-out infinite alternate}
.orb.a{width:30rem;height:30rem;top:-6rem;right:-8rem}
.orb.b{width:24rem;height:24rem;top:50%;left:-9rem;opacity:.07}
.orb.c{width:20rem;height:20rem;top:80%;right:15%;opacity:.08}
@keyframes drift{from{transform:translate(0,0) scale(1)}to{transform:translate(50px,-40px) scale(1.2)}}
[data-par]{transform:translate3d(0,var(--py,0px),0)}
@keyframes bob{50%{transform:translateY(-5px)}}

/* sections */
section{position:relative;padding:5rem 0}
section::before{content:"";position:absolute;top:0;left:0;right:0;height:1px;background:#3a3a3a;transform:scaleX(0);transform-origin:left;transition:transform 1.2s cubic-bezier(.2,.8,.2,1)}
section.in::before{transform:scaleX(1)}
.eyebrow{margin:0 0 .5rem;color:var(--muted);letter-spacing:.2em;font-size:.85rem}
section h2{font-size:2.5rem;margin-bottom:2.25rem}
.about{max-width:40rem;color:#d4d4d4}

/* scroll reveal: fades in when entering, out when leaving */
.reveal{opacity:0;transform:translateY(32px);transition:opacity .6s ease,transform .6s ease}
.reveal.in{opacity:1;transform:none;transition-delay:var(--d,0ms)}
.reveal.zoom{transform:translateY(36px) scale(.93)}
.reveal.left{transform:translateX(-32px)}.reveal.right{transform:translateX(32px)}
.reveal.in.left,.reveal.in.right,.reveal.in.zoom{transform:none}

/* skills: white squares, 4 per row */
.skills{display:grid;grid-template-columns:repeat(3,1fr);gap:1.1rem}
.skill{background:#000;color:#fff;border:1.5px solid #fff;border-radius:1rem;padding:1.4rem;display:flex;flex-direction:column;gap:.7rem;min-height:15rem;transition:transform .25s,box-shadow .25s}
.skill:hover,.project:hover{background:radial-gradient(16rem circle at var(--mx,50%) var(--my,50%),rgba(255,255,255,.13),transparent 65%),#000}
.skill:hover{box-shadow:0 0 28px rgba(255,255,255,.18)}
.skill.reveal.in:hover{transform:translateY(-6px)}
.icons{display:flex;gap:.5rem}
.chip{width:3.4rem;height:3.4rem;background:#fff;border-radius:.8rem;display:grid;place-items:center;padding:.55rem;animation:bob 4s ease-in-out infinite;animation-delay:calc(var(--i,0) * -.7s)}
.chip img{width:100%;height:100%;object-fit:contain}
.skill h3{font-size:1.15rem;margin-top:auto}
.pct{font-family:var(--font-head);font-weight:700;font-size:2.4rem;line-height:1}
.track{height:.55rem;background:#333;border-radius:99px;overflow:hidden}
.fill{height:100%;width:0;background:#fff;border-radius:99px;transition:width 1.1s cubic-bezier(.2,.8,.2,1)}
.skill.in .fill{width:var(--w)}

/* tools */
.tools{display:grid;grid-template-columns:repeat(5,1fr);gap:1rem}
.tool{background:#000;border:1.5px solid #fff;border-radius:1rem;padding:1.3rem .6rem;display:flex;flex-direction:column;align-items:center;gap:.8rem;text-align:center;min-width:0;transition:transform .25s,box-shadow .25s}
.tool:hover{background:radial-gradient(12rem circle at var(--mx,50%) var(--my,50%),rgba(255,255,255,.13),transparent 65%),#000;box-shadow:0 0 24px rgba(255,255,255,.16)}
.tool.reveal.in:hover{transform:translateY(-6px)}
.tool .chip{width:3.2rem;height:3.2rem}
.tool span.name{font-family:var(--font-head);font-weight:700;font-size:1rem;line-height:1.2;overflow-wrap:anywhere}
.subhead{font-size:1.6rem;margin:3.5rem 0 .75rem}
.ai-note{max-width:40rem;color:#d4d4d4;margin:0 0 1.75rem}

/* projects */
.projects{display:grid;grid-template-columns:repeat(3,1fr);gap:1.4rem}
.project{min-width:0}
.project{background:var(--panel);border:1px solid var(--line);border-radius:1rem;overflow:hidden;display:flex;flex-direction:column;transition:border-color .25s,transform .25s}
.project:hover{border-color:#fff}
.media{padding:1.25rem;background:#111;background-image:radial-gradient(#2a2a2a 1px,transparent 1px);background-size:16px 16px;display:grid;place-items:center;min-height:15rem}
.frame{width:100%;background:#000;border:1px solid #333;border-radius:.7rem;overflow:hidden}
.frame-bar{display:flex;gap:.35rem;padding:.55rem .7rem;border-bottom:1px solid #333}
.frame-bar i{width:.6rem;height:.6rem;border-radius:50%;background:#444}
.frame img,.frame .ph{display:block;width:100%;aspect-ratio:16/10;object-fit:cover}
.phone{width:8.5rem;border:6px solid #333;border-radius:1.6rem;overflow:hidden;background:#000;position:relative}
.phone::before{content:"";position:absolute;top:.35rem;left:50%;width:2.2rem;height:.45rem;margin-left:-1.1rem;background:#333;border-radius:99px;z-index:1}
.phone img,.phone .ph{display:block;width:100%;aspect-ratio:9/19;object-fit:cover}
.ph{display:grid;place-items:center;color:#555;font-size:.8rem;background:#0a0a0a;text-align:center;padding:.5rem}
.body{padding:1.4rem;display:flex;flex-direction:column;gap:.75rem;flex:1}
.badges{display:flex;flex-wrap:wrap;gap:.5rem}
.badge.solid{background:#fff;color:#000}
.badge{font-size:.75rem;letter-spacing:.12em;text-transform:uppercase;border:1px solid #fff;border-radius:99px;padding:.1rem .7rem}
.body h3{font-size:1.4rem}
.body p{margin:0;color:var(--muted);flex:1}
.tags{display:flex;flex-wrap:wrap;gap:.4rem;padding:0;margin:0;list-style:none}
.tags li{font-size:.85rem;padding:.15rem .65rem;border:1px solid #333;border-radius:99px;color:#d4d4d4}
.links{display:flex;flex-wrap:wrap;gap:.5rem;margin-top:.25rem}

/* project popup */
.media[data-open]{cursor:pointer}
dialog{border:1.5px solid #fff;border-radius:1rem;background:#050505;color:#fff;padding:0;width:min(66rem,94vw);max-height:90vh;overflow:auto;opacity:0;transform:translateY(24px) scale(.97);transition:opacity .35s ease,transform .45s cubic-bezier(.2,.8,.2,1),overlay .35s allow-discrete,display .35s allow-discrete}
dialog[open]{opacity:1;transform:none}
@starting-style{dialog[open]{opacity:0;transform:translateY(24px) scale(.97)}}
dialog::backdrop{background:rgba(0,0,0,.82);backdrop-filter:blur(4px)}
html.modal-open{overflow:hidden}
.pm-close{position:sticky;top:.6rem;float:right;margin:.6rem .6rem 0 0;width:2.4rem;height:2.4rem;border-radius:50%;border:1.5px solid #fff;background:#000;color:#fff;font-size:1.5rem;line-height:1;cursor:pointer;z-index:3;transition:background .2s,color .2s,transform .25s}
.pm-close:hover{background:#fff;color:#000;transform:rotate(90deg)}
.pm-grid{display:grid;grid-template-columns:1fr;gap:1.6rem;padding:1.75rem}
.pm-stage{position:relative;background:#111;border:1px solid #333;border-radius:.7rem;overflow:hidden;aspect-ratio:16/10;max-height:62vh;display:grid;place-items:center}
.pm-stage img{width:100%;height:100%;object-fit:contain;display:block;transition:opacity .25s;cursor:zoom-in}
.pm-empty{display:none;color:var(--muted)}
.pm-nav{position:absolute;top:50%;transform:translateY(-50%);width:2.4rem;height:2.4rem;border-radius:50%;border:1.5px solid #fff;background:rgba(0,0,0,.7);color:#fff;font-size:1.6rem;line-height:1;cursor:pointer}
.pm-nav:hover{background:#fff;color:#000}.pm-nav.prev{left:.6rem}.pm-nav.next{right:.6rem}
.pm-cap{margin:.6rem 0 .5rem;color:var(--muted);font-size:.95rem;min-height:1.6em}
.pm-thumbs{display:flex;gap:.5rem;flex-wrap:wrap}
.pm-thumbs button{padding:0;width:4.6rem;aspect-ratio:16/10;border:1.5px solid #333;border-radius:.4rem;overflow:hidden;background:#111;cursor:pointer;opacity:.6;transition:opacity .2s,border-color .2s}
.pm-thumbs button[aria-current="true"],.pm-thumbs button:hover{opacity:1;border-color:#fff}
.pm-thumbs img{width:100%;height:100%;object-fit:cover;display:block}
.pm-info{display:flex;flex-direction:column;gap:.85rem}
.pm-info h3{font-size:2rem}.pm-info p{margin:0;color:#d4d4d4}
.pm-info h4{margin:.4rem 0 0;font-family:var(--font-head);font-size:1rem;letter-spacing:.12em;text-transform:uppercase;color:var(--muted)}
.pm-feat{margin:0;padding:0;list-style:none;display:grid;grid-template-columns:1fr;gap:.7rem 2.2rem}
.pm-feat li{padding-left:1.5rem;position:relative;color:#e5e5e5;font-size:.98rem}
.pm-feat li::before{content:"";position:absolute;left:0;top:.6em;width:.7rem;height:1.5px;background:#fff}

@media (min-width:700px){.pm-feat{grid-template-columns:1fr 1fr}}
@media (max-width:640px){
  .projects{grid-template-columns:1fr;gap:1.8rem}
  .media{min-height:0;padding:1.4rem}
  .project .body{padding:1.7rem;gap:1.1rem}
  .project .body h3{font-size:2.1rem}
  .project .body p{font-size:1.4rem;line-height:1.6}
  .project .badge{font-size:1.05rem}
  .project .tags li{font-size:1.2rem}
  .project .btn.sm,.pm-info .btn.sm{font-size:1.3rem;padding:.75rem 1.4rem}
  dialog{width:96vw;max-height:92vh}
  .pm-grid{padding:1.3rem;gap:1.4rem}
  .pm-info{gap:1.1rem}
  .pm-info h3{font-size:2.3rem}
  .pm-info p{font-size:1.45rem;line-height:1.6}
  .pm-info h4{font-size:1.15rem}
  .pm-feat li{font-size:1.4rem;padding-left:1.7rem}
  .pm-cap{font-size:1.2rem}
  .pm-thumbs button{width:7rem}
  .pm-nav{width:3rem;height:3rem;font-size:2rem}
  .pm-close,.rm-close{width:3.2rem;height:3.2rem;font-size:2rem}
  .rm-bar h3{font-size:1.9rem}
  .rm-bar .btn.sm{font-size:1.3rem;padding:.7rem 1.2rem}
  .rm-body{height:70vh}
  .cat{font-size:1.7rem}
  .social .btn{font-size:1.35rem}
  #rmodal{width:96vw}
}

/* contact: underline fields */
form{display:grid;gap:2rem;max-width:46rem}
.row{display:grid;grid-template-columns:1fr 1fr;gap:2rem}
.field{display:grid;gap:.2rem}
.field label{font-size:.8rem;letter-spacing:.14em;text-transform:uppercase;color:var(--muted)}
.field input,.field textarea{font:inherit;font-size:1.15rem;color:#fff;background:transparent;border:0;border-bottom:1.5px solid #444;border-radius:0;padding:.6rem 0;width:100%;transition:border-color .25s,box-shadow .25s}
.field textarea{min-height:7rem;resize:vertical}
.field input:focus,.field textarea:focus{outline:0;border-color:#fff;box-shadow:0 1.5px 0 #fff}
input:-webkit-autofill{-webkit-box-shadow:0 0 0 100px #000 inset;-webkit-text-fill-color:#fff}
.err{color:#ff8a8a;font-size:.9rem}
.ok{border:1.5px solid #fff;border-radius:.5rem;padding:1rem 1.2rem;max-width:46rem;margin-bottom:1.5rem}
.hp{position:absolute;left:-9999px}

@media (pointer:coarse){.field input,.field textarea{font-size:max(1.15rem,16px)}}

/* technical skills groups */
.group+.group{margin-top:2.6rem}
.cat{font-size:1.35rem;margin:0 0 1rem;color:#d4d4d4;letter-spacing:.02em}
.chip-text{font-family:var(--font-head);font-size:1.15rem;color:#000;letter-spacing:.02em}
.ok.fail{border-color:#ff8a8a;color:#ffb3b3}
.social{margin-top:2.6rem}
.social .links{margin-top:.8rem;gap:.8rem}
.social .btn{display:inline-flex;align-items:center;gap:.6rem}
.chip.sm{width:1.9rem;height:1.9rem;padding:.28rem;border-radius:.45rem;animation:none}

/* resume viewer */
#rmodal{width:min(62rem,94vw)}
.rm-bar{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:.8rem;padding:1rem 1.3rem;border-bottom:1px solid #333}
.rm-bar h3{font-size:1.5rem}
.rm-actions{display:flex;flex-wrap:wrap;align-items:center;gap:.6rem}
.rm-close{width:2.4rem;height:2.4rem;border-radius:50%;border:1.5px solid #fff;background:#000;color:#fff;font-size:1.5rem;line-height:1;cursor:pointer;transition:background .2s,color .2s,transform .25s}
.rm-close:hover{background:#fff;color:#000;transform:rotate(90deg)}
.rm-body{height:74vh;background:#111}
.rm-body object{display:block;width:100%;height:100%}
.rm-fallback{padding:1.5rem;color:var(--muted)}

/* back to top */
.to-top{position:fixed;right:1.25rem;bottom:1.25rem;width:max(3.2rem,44px);height:max(3.2rem,44px);border-radius:50%;border:1.5px solid #fff;background:#fff;color:#000;cursor:pointer;display:grid;place-items:center;opacity:0;visibility:hidden;transform:scale(.3);transition:opacity .35s ease,transform .55s cubic-bezier(.34,1.56,.64,1),visibility .35s,background .2s,color .2s;z-index:40}
.to-top.show{opacity:1;visibility:visible;transform:scale(1)}
.to-top.show:hover{background:#000;color:#fff;transform:scale(1.14)}
.to-top.show:active{transform:scale(.94)}
.to-top svg{display:block}
.to-top.going{transform:scale(1.12)}
.to-top.going svg{animation:rise .7s ease-in-out infinite}
.to-top.going::after{content:"";position:absolute;inset:-2px;border-radius:50%;border:1.5px solid #fff;animation:ring .9s ease-out infinite}
@keyframes rise{0%{transform:translateY(0);opacity:1}45%{transform:translateY(-16px);opacity:0}46%{transform:translateY(16px);opacity:0}100%{transform:translateY(0);opacity:1}}
@keyframes ring{from{transform:scale(1);opacity:.8}to{transform:scale(1.9);opacity:0}}

footer{border-top:1px solid var(--line);padding:2rem 0;color:var(--muted);font-size:.95rem}
footer .wrap{display:flex;justify-content:space-between;flex-wrap:wrap;gap:.5rem}

@media (prefers-reduced-motion:reduce){
  html[data-motion="respect"] dialog{transition:none}
  html[data-motion="respect"]{scroll-behavior:auto}
  html[data-motion="respect"] .reveal,html[data-motion="respect"] .reveal.left,html[data-motion="respect"] .reveal.right,html[data-motion="respect"] .reveal.zoom{opacity:1;transform:none;transition:none}
  html[data-motion="respect"] section::before{transform:none;transition:none}
  html[data-motion="respect"] .fill,html[data-motion="respect"] .to-top{transition:none}
  html[data-motion="respect"] .hero-photo img,html[data-motion="respect"] .chip,html[data-motion="respect"] .orb i,html[data-motion="respect"] .to-top.going svg,html[data-motion="respect"] .to-top.going::after{animation:none}
  html[data-motion="respect"] [data-par],html[data-motion="respect"] .orb{transform:none}
}
</style>
</head>
<body>
<div class="ambient" aria-hidden="true">
  <div class="orb a" data-orb="-0.10"><i style="animation-duration:16s"></i></div>
  <div class="orb b" data-orb="-0.18"><i style="animation-duration:20s;animation-delay:-6s"></i></div>
  <div class="orb c" data-orb="-0.06"><i style="animation-duration:13s;animation-delay:-3s"></i></div>
</div>

<main>
  <div class="wrap hero" id="top">
    <div class="hero-text">
      <h1 class="reveal left">{{ $p['name'] }}</h1>
      <p class="role reveal" style="--d:150ms">{{ $p['title'] }}</p>
      <p class="tag reveal" style="--d:250ms">{{ $p['tagline'] }}</p>
      <div class="reveal" style="--d:350ms"><a class="btn" href="#projects">See my projects</a> <a class="btn ghost" href="#contact">Hire me</a>
        @if ($resumeOk)<button type="button" class="btn ghost" id="resumeBtn">Download Resume</button>
        @elseif (app()->environment('local'))<span class="btn ghost" style="opacity:.45;cursor:default">Resume not found: public/{{ $p['resume'] ?? 'resume/resume.pdf' }}</span>@endif</div>
    </div>
    @if (!empty($p['photo']) && file_exists(public_path($p['photo'])))
      <figure class="hero-photo reveal right" style="--d:200ms"><div class="par" data-par="0.12" data-max="50"><img src="{{ asset($p['photo']) }}" alt="Photo of {{ $p['name'] }}"></div></figure>
    @elseif (app()->environment('local'))
      <figure class="hero-photo"><div class="photo-missing">Photo not found.<br>Save it as public/{{ $p['photo'] }}</div></figure>
    @endif
  </div>

  <section id="about"><div class="wrap">
    <p class="eyebrow reveal">01</p><h2 class="reveal">About me</h2>
    <p class="about reveal" style="--d:100ms">{{ $p['about'] }}</p>
  </div></section>

  <section id="projects"><div class="wrap">
    <p class="eyebrow reveal">02</p><h2 class="reveal">Projects</h2>
    <div class="projects">
      @foreach ($p['projects'] as $pr)
        @php $has = !empty($pr['image']) && file_exists(public_path($pr['image'])); $type = $pr['type'] ?? 'web'; @endphp
        <article class="project reveal zoom" style="--d:{{ ($loop->index % 3) * 120 }}ms">
          <div class="media" data-open="{{ $loop->index }}" title="View project details">
            @if ($type === 'mobile')
              <div class="phone">@if ($has)<img src="{{ asset($pr['image']) }}" alt="Screenshot of {{ $pr['title'] }}" loading="lazy">@else<div class="ph">Add screenshot</div>@endif</div>
            @else
              <div class="frame">
                <div class="frame-bar"><i></i><i></i><i></i></div>
                @if ($has)<img src="{{ asset($pr['image']) }}" alt="Screenshot of {{ $pr['title'] }}" loading="lazy">@else<div class="ph">Add screenshot</div>@endif
              </div>
            @endif
          </div>
          <div class="body">
            <div class="badges"><span class="badge">{{ $labels[$type] ?? 'Project' }}</span>@if (!empty($pr['status']))<span class="badge solid">{{ $pr['status'] }}</span>@endif</div>
            <h3>{{ $pr['title'] }}</h3>
            <p>{{ $pr['description'] }}</p>
            <ul class="tags">@foreach ($pr['stack'] as $t)<li>{{ $t }}</li>@endforeach</ul>
            <div class="links">
              <button type="button" class="btn sm" data-open="{{ $loop->index }}">View details</button>
              @if (!$isSet($pr['github'] ?? null) && app()->environment('local'))<span class="btn sm ghost" style="opacity:.45;cursor:default">GitHub link not set</span>@endif
              @foreach ($linksOf($pr) as $l)<a class="btn sm ghost" href="{{ $l[1] }}" target="_blank" rel="noopener">{{ $l[0] }}</a>@endforeach
            </div>
          </div>
        </article>
      @endforeach
    </div>
  </div></section>

  <section id="skills"><div class="wrap">
    <p class="eyebrow reveal">03</p><h2 class="reveal">Technical Skills &amp; Tools</h2>
    @foreach ($p['skill_groups'] ?? [] as $g)
      <div class="group">
        <h3 class="cat reveal">{{ $g['name'] }}</h3>
        <div class="tools">
          @foreach ($g['items'] as $t)
            <div class="tool reveal zoom" style="--d:{{ ($loop->index % 5) * 80 }}ms;--i:{{ $loop->index }}"><span class="chip">@if (isset($t['text']))<b class="chip-text">{{ $t['text'] }}</b>@else<img src="{{ $logo($t) }}" alt="" loading="lazy">@endif</span><span class="name">{{ $t['name'] }}</span></div>
          @endforeach
        </div>
      </div>
    @endforeach
    @if (!empty($p['ai_tools']))
      <h3 class="subhead reveal">AI tools I work with</h3>
      <p class="ai-note reveal">{{ $p['ai_note'] ?? '' }}</p>
      <div class="tools">
        @foreach ($p['ai_tools'] as $t)
          <div class="tool reveal zoom" style="--d:{{ ($loop->index % 5) * 80 }}ms;--i:{{ $loop->index }}"><span class="chip"><img src="{{ $logo($t) }}" alt="" loading="lazy"></span><span class="name">{{ $t['name'] }}</span></div>
        @endforeach
      </div>
    @endif
  </div></section>





  <section id="contact"><div class="wrap">
    <p class="eyebrow reveal">04</p><h2 class="reveal">Contact me</h2>
    @if (session('sent'))<div class="ok" role="status">{{ session('sent') }}</div>@endif
    @if (session('failed'))<div class="ok fail" role="alert">{{ session('failed') }}</div>@endif
    <form method="POST" action="{{ route('contact') }}">
      @csrf
      <div class="hp" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
      <div class="row reveal">
        <div class="field"><label for="name">Name</label><input id="name" name="name" value="{{ old('name') }}" required>@error('name')<span class="err">{{ $message }}</span>@enderror</div>
        <div class="field"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required>@error('email')<span class="err">{{ $message }}</span>@enderror</div>
      </div>
      <div class="field reveal" style="--d:120ms"><label for="subject">Subject</label><input id="subject" name="subject" value="{{ old('subject') }}" required>@error('subject')<span class="err">{{ $message }}</span>@enderror</div>
      <div class="field reveal" style="--d:220ms"><label for="message">Message</label><textarea id="message" name="message" required>{{ old('message') }}</textarea>@error('message')<span class="err">{{ $message }}</span>@enderror</div>
      <div class="reveal" style="--d:320ms"><button class="btn" type="submit">Send message</button></div>
    </form>
    @if ($isSet($p['github'] ?? null) || $isSet($p['linkedin'] ?? null))
      <div class="social reveal">
        <p class="eyebrow">OTHER WAYS TO REACH ME</p>
        <div class="links">
          @if ($isSet($p['github'] ?? null))<a class="btn ghost" href="{{ $p['github'] }}" target="_blank" rel="noopener"><span class="chip sm"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon@v2.16.0/icons/github/github-original.svg" alt=""></span>GitHub</a>@endif
          @if ($isSet($p['linkedin'] ?? null))<a class="btn ghost" href="{{ $p['linkedin'] }}" target="_blank" rel="noopener"><span class="chip sm"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon@v2.16.0/icons/linkedin/linkedin-original.svg" alt=""></span>LinkedIn</a>@endif
        </div>
      </div>
    @endif
  </div></section>
</main>

<footer><div class="wrap reveal">
  <span>{{ str_replace([':year', ':name'], [date('Y'), $p['name']], $p['footer']['left']) }}</span>
  <span>{{ $p['footer']['right'] }}</span>
</div></footer>

@if ($resumeOk)
<dialog id="rmodal" aria-labelledby="rm-title">
  <div class="rm-bar">
    <h3 id="rm-title">Resume</h3>
    <div class="rm-actions">
      <a class="btn sm" href="{{ asset($p['resume']) }}" download="{{ $resumeName }}">Download</a>
      <a class="btn sm ghost" href="{{ asset($p['resume']) }}" target="_blank" rel="noopener">Open in new tab</a>
      <button type="button" class="rm-close" id="rmClose" aria-label="Close">&times;</button>
    </div>
  </div>
  <div class="rm-body">
    <object id="rmObj" type="application/pdf" data-src="{{ asset($p['resume']) }}#view=FitH"><p class="rm-fallback">Your browser can't preview PDFs here. Use the Download or Open in new tab buttons above.</p></object>
  </div>
</dialog>
@endif
<dialog id="pmodal" aria-labelledby="pm-title">
  <button type="button" class="pm-close" id="pmClose" aria-label="Close">&times;</button>
  <div class="pm-grid">
    <div class="pm-gallery">
      <div class="pm-stage"><img id="pmImg" alt=""><div class="pm-empty" id="pmEmpty">Screenshots coming soon</div>
        <button type="button" class="pm-nav prev" id="pmPrev" aria-label="Previous screenshot">&#8249;</button>
        <button type="button" class="pm-nav next" id="pmNext" aria-label="Next screenshot">&#8250;</button></div>
      <p class="pm-cap" id="pmCap"></p>
      <div class="pm-thumbs" id="pmThumbs"></div>
    </div>
    <div class="pm-info">
      <div class="badges" id="pmBadges"></div>
      <h3 id="pm-title"></h3>
      <p id="pmDesc"></p>
      <h4>What it includes</h4>
      <ul class="pm-feat" id="pmFeat"></ul>
      <ul class="tags" id="pmStack"></ul>
      <div class="links" id="pmLinks"></div>
    </div>
  </div>
</dialog>
<script type="application/json" id="projects-data">@json($popup)</script>

<button class="to-top" id="toTop" type="button" aria-label="Back to top"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5M5 12l7-7 7 7"/></svg></button>

<script>
const reduce = document.documentElement.dataset.motion === 'respect' && matchMedia('(prefers-reduced-motion:reduce)').matches;

// Fade in when an element enters the screen, fade out when it leaves.
function countTo(el, to) {
  const num = el.querySelector('.num');
  cancelAnimationFrame(el._raf);
  if (to === 0 || reduce) { num.textContent = to; return; }
  const t0 = performance.now();
  const step = t => {
    const k = Math.min((t - t0) / 1100, 1);
    num.textContent = Math.round(to * (1 - Math.pow(1 - k, 3)));
    if (k < 1) el._raf = requestAnimationFrame(step);
  };
  el._raf = requestAnimationFrame(step);
}
const io = new IntersectionObserver(entries => entries.forEach(e => {
  e.target.classList.toggle('in', e.isIntersecting);
  if (e.target.dataset.level) countTo(e.target, e.isIntersecting ? +e.target.dataset.level : 0);
}), {threshold: .15});
document.querySelectorAll('.reveal').forEach(el => io.observe(el));

// Back-to-top button + scroll-triggered parallax (the idle loops run in CSS).
const toTop = document.getElementById('toTop');
const pars = [...document.querySelectorAll('[data-par]')], orbs = [...document.querySelectorAll('[data-orb]')];
let queued = false;
function frame() {
  queued = false;
  toTop.classList.toggle('show', scrollY > 400);
  if (reduce) return;
  orbs.forEach(o => o.style.setProperty('--py', scrollY * o.dataset.orb + 'px'));
  const mid = innerHeight / 2;
  pars.forEach(el => {
    const r = el.parentElement.getBoundingClientRect();
    const max = +el.dataset.max || 40;
    const y = (mid - (r.top + r.height / 2)) * el.dataset.par;
    el.style.setProperty('--py', Math.max(-max, Math.min(max, y)) + 'px');
  });
}
const onScroll = () => { if (!queued) { queued = true; requestAnimationFrame(frame); } };
addEventListener('scroll', onScroll, {passive: true}); addEventListener('resize', onScroll); frame();

// Return to top: eased glide, longer pages take a little longer. Any touch/scroll cancels it.
let gliding = false;
toTop.addEventListener('click', () => {
  if (gliding || scrollY <= 0) return;
  if (reduce) { scrollTo(0, 0); return; }
  const from = scrollY, dur = Math.min(1500, Math.max(700, from * 0.35)), t0 = performance.now();
  const root = document.documentElement, ease = k => k < .5 ? 4*k*k*k : 1 - Math.pow(-2*k + 2, 3) / 2;
  const cancel = () => finish();
  function finish() {
    gliding = false; toTop.classList.remove('going'); root.style.scrollBehavior = '';
    ['wheel', 'touchstart', 'keydown'].forEach(t => removeEventListener(t, cancel));
  }
  gliding = true; toTop.classList.add('going'); root.style.scrollBehavior = 'auto';
  ['wheel', 'touchstart', 'keydown'].forEach(t => addEventListener(t, cancel, {passive: true}));
  (function step(t) {
    if (!gliding) return;
    const k = Math.min((t - t0) / dur, 1);
    scrollTo(0, from * (1 - ease(k)));
    k < 1 ? requestAnimationFrame(step) : finish();
  })(t0);
});

// Section divider lines draw in as each section arrives.
const lineIO = new IntersectionObserver(es => es.forEach(e => e.target.classList.toggle('in', e.isIntersecting)), {threshold: .03});
document.querySelectorAll('section').forEach(s => lineIO.observe(s));

// Project popup: screenshots + the parts of each project.
const pData = JSON.parse(document.getElementById('projects-data').textContent);
const dlg = document.getElementById('pmodal'), pmImg = document.getElementById('pmImg'), pmCap = document.getElementById('pmCap');
const pmThumbs = document.getElementById('pmThumbs'), pmEmpty = document.getElementById('pmEmpty');
let shots = [], cur = 0, opener = null;
const el = (tag, cls, text) => { const n = document.createElement(tag); if (cls) n.className = cls; if (text) n.textContent = text; return n; };
function showShot(i) {
  if (!shots.length) return;
  cur = (i + shots.length) % shots.length;
  pmImg.style.opacity = 0;
  setTimeout(() => { pmImg.src = shots[cur].src; pmImg.alt = shots[cur].caption; pmCap.textContent = shots[cur].caption + '  ·  ' + (cur + 1) + ' / ' + shots.length + '  ·  tap image to enlarge'; pmImg.style.opacity = 1; }, reduce ? 0 : 120);
  [...pmThumbs.children].forEach((b, k) => b.setAttribute('aria-current', k === cur ? 'true' : 'false'));
}
function openProject(i) {
  const d = pData[i]; if (!d) return;
  shots = d.shots; cur = 0;
  document.getElementById('pm-title').textContent = d.title;
  document.getElementById('pmDesc').textContent = d.description;
  const badges = document.getElementById('pmBadges'); badges.replaceChildren(el('span', 'badge', d.type));
  if (d.status) badges.append(el('span', 'badge solid', d.status));
  document.getElementById('pmFeat').replaceChildren(...d.features.map(t => el('li', '', t)));
  document.getElementById('pmStack').replaceChildren(...d.stack.map(t => el('li', '', t)));
  document.getElementById('pmLinks').replaceChildren(...d.links.map(l => { const a = el('a', 'btn sm ghost', l[0]); a.href = l[1]; a.target = '_blank'; a.rel = 'noopener'; return a; }));
  pmThumbs.replaceChildren(...shots.map((s, k) => { const b = el('button'); b.type = 'button'; b.setAttribute('aria-label', s.caption); const im = el('img'); im.src = s.src; im.alt = ''; b.append(im); b.onclick = () => showShot(k); return b; }));
  const has = shots.length > 0;
  pmImg.style.display = has ? 'block' : 'none'; pmEmpty.style.display = has ? 'none' : 'block';
  document.getElementById('pmPrev').style.display = document.getElementById('pmNext').style.display = shots.length > 1 ? '' : 'none';
  pmCap.textContent = ''; if (has) showShot(0);
  document.documentElement.classList.add('modal-open'); dlg.showModal();
}
document.addEventListener('click', e => { const o = e.target.closest('[data-open]'); if (o) { opener = o; openProject(+o.dataset.open); } });
pmImg.onclick = () => window.open(pmImg.src, '_blank', 'noopener');
document.getElementById('pmClose').onclick = () => dlg.close();
document.getElementById('pmPrev').onclick = () => showShot(cur - 1);
document.getElementById('pmNext').onclick = () => showShot(cur + 1);
dlg.addEventListener('click', e => { if (e.target === dlg) dlg.close(); });           // click outside closes
dlg.addEventListener('close', () => { document.documentElement.classList.remove('modal-open'); opener && opener.focus && opener.focus(); });
dlg.addEventListener('keydown', e => { if (e.key === 'ArrowLeft') showShot(cur - 1); if (e.key === 'ArrowRight') showShot(cur + 1); });

// Resume viewer
const rm = document.getElementById('rmodal');
if (rm) {
  const obj = document.getElementById('rmObj');
  document.getElementById('resumeBtn').addEventListener('click', () => {
    if (!obj.getAttribute('data')) obj.setAttribute('data', obj.dataset.src);
    document.documentElement.classList.add('modal-open'); rm.showModal();
  });
  document.getElementById('rmClose').onclick = () => rm.close();
  rm.addEventListener('click', e => { if (e.target === rm) rm.close(); });
  rm.addEventListener('close', () => document.documentElement.classList.remove('modal-open'));
}

// Light follows the cursor over skill and project cards.
document.addEventListener('pointermove', e => {
  const c = e.target.closest('.skill, .project, .tool');
  if (!c) return;
  const r = c.getBoundingClientRect();
  c.style.setProperty('--mx', (e.clientX - r.left) + 'px');
  c.style.setProperty('--my', (e.clientY - r.top) + 'px');
});


// Address bar follows the section on screen: / , /#skills , /#projects ...
const spy = new IntersectionObserver(entries => entries.forEach(en => {
  if (!en.isIntersecting) return;
  const id = en.target.id;
  history.replaceState(null, '', id === 'top' ? location.pathname + location.search : '#' + id);
}), {rootMargin: '-45% 0px -50% 0px'});
['top', 'about', 'projects', 'skills', 'contact'].forEach(id => spy.observe(document.getElementById(id)));
</script>
</body>
</html>
