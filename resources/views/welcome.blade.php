<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ChatBot</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    [hidden] {
      display: none !important
    }

    body {
      font-family: Arial, sans-serif;
      color-scheme: dark
    }

    #pro-dialog {
      width: min(1236px, calc(100% - 2rem));
      max-height: calc(100dvh - 2rem);
    }

    .pro-circuit {
      position: absolute;
      inset-block: 4% 5%;
      width: min(22%, 270px);
      overflow: hidden;
      pointer-events: none;
      color: rgb(0 140 255 / 15%);
    }

    .pro-circuit span {
      position: absolute;
      left: 0;
      width: var(--length);
      top: var(--track);
      height: 2px;
      background: currentColor;
    }

    .pro-circuit span::after {
      content: "";
      position: absolute;
      right: -25px;
      width: 28px;
      height: 19px;
      border-bottom: 2px solid;
      border-right: 2px solid;
      transform: translateY(-17px) skewX(-44deg);
    }
  </style>
</head>

<body class="bg-[#0f0f0f] text-white selection:bg-cyan-300 selection:text-slate-950">
  <div class="mx-auto grid min-h-dvh md:grid-cols-[240px_minmax(0,1fr)] 2xl:grid-cols-[296px_minmax(0,1fr)]">
    <aside aria-label="Main sidebar"
      class="bg-black md:sticky md:top-0 md:max-h-dvh md:self-start md:overflow-y-auto md:overscroll-y-contain">
      <div class="flex min-h-[113px] items-center gap-3 border-b border-white/10 px-5 2xl:px-[30px]">
        <div id="brand" class="flex items-center gap-3"><img
            src="{{ asset('img.jpg') }}" alt="ChatBot"
            class="size-[70px] shrink-0 rounded-[14px] bg-[#1b1c1e] object-cover">
          <div>
            <div class="flex items-center gap-2">
              <h1 class="text-[18px] font-bold leading-tight">ChatBot</h1>
              @if (session('has_pro_subscription'))
                <span class="rounded-full bg-emerald-500/20 px-2 py-0.5 text-xs font-bold text-emerald-400 border border-emerald-500/30">PRO</span>
              @endif
            </div>
            <p class="mt-1 text-sm text-neutral-400">Powered by</p>
            <p class="font-bold leading-tight">ChatGPT &amp; GPT-4.0</p>
          </div>
        </div>
        <h1 id="name-brand" hidden class="text-[28px] font-bold leading-tight">AI Business Name Generator</h1>
      </div>
      <nav aria-label="AI tools"
        class="grid grid-cols-2 gap-3 border-b border-white/10 px-4 pb-1 pt-[18px] md:grid-cols-1 2xl:px-7"><button
          data-view="chat" aria-pressed="true"
          class="flex h-[50px] items-center gap-2 rounded-[16px] border-2 border-transparent bg-[#1b1c1e] px-4 text-left text-sm hover:bg-[#242527] aria-pressed:border-[#008cff]"><img
            alt="" class="size-9 shrink-0"
            src="data:image/png;base64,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">Ask
          AI with Text</button>
          
        <button data-view="voice" aria-pressed="false"
          class="flex h-[50px] items-center gap-2 rounded-[16px] border-2 border-transparent bg-[#1b1c1e] px-4 text-left text-sm hover:bg-[#242527] aria-pressed:border-[#008cff]"><img
            alt="" class="size-9 shrink-0"
            src="data:image/png;base64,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">Ask
          with Voice</button>
        <button data-view="image" aria-pressed="false" aria-label="Ask by Image"
          class="flex h-[50px] items-center gap-2 rounded-[16px] border-2 border-transparent bg-[#1b1c1e] px-4 text-left text-sm hover:bg-[#242527] aria-pressed:border-[#008cff]"><img
            alt="" class="size-9 shrink-0"
            src="data:image/png;base64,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">Ask
          by Image</button>
        <button data-view="tasks" aria-pressed="false"
          class="flex h-[50px] items-center gap-2 rounded-[16px] border-2 border-transparent bg-[#1b1c1e] px-4 text-left text-sm hover:bg-[#242527] aria-pressed:border-[#008cff]"><img
            alt="" class="size-9 shrink-0"
            src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACQAAAAkCAIAAABuYg/PAAAHKElEQVR4nMVWa4xdVRX+vnXOvXcevTNtpZ2+KSIUqSK0MVBqMBohJiYqqECCaEQj/FARX/EPCIGYoPGBifEVYjSkSAElxAdNCC9DgKAY0RIgNhTb2nY6tHfmzsw9j73X549z78yd6dSfuH7tnLP3/tZa+1trfVy/YRPeLLM3Den/BEaAvQUWLk52SFL/Hkl9Z63/1yJLCaj/ot7WvoU3RkZ2XvPZi6+5bmik+fxD9z/9029/8iPD131qzIRHHmvdeuf+qXYkIBjgiy7sNy5JEMo075tfeNO33n31Z1bWJBiA7bx/Gx8AA2SW+zPPtT7xpX8BBngvE16FDC6IMO37NLcboK8+e+v7vnrzmi1bJR1Il/1hwt+xzM4ZFskAIJYAeCLT4c6OLYN7Hz8fwN6XO1+5/bWDhzPKBCxCAmCaz6/P/TztrHOv+Mm9qy/Y4UMjGh7d0EhU6tH/xEzqRIQQLNKisLfAbKrR+uiQjQzy4m3Dzzx03sc/tFqnfLMevvqi/sCdP/Nlo5mL7D7/ZWvTLKjjoBQE92gAzq6hYXRFdzODRMTbvrBuzxPH29O+IFW91MElyipUysa27ayt2ZRF5M4sWu7MIvIIAWVk7vQIBHmQhhOmQKkkQKV7kIfYHLQd5zerVC2ODBXl2H1b0YWYC1EyF4wkJUCSRAKuXI7ojIIRpGIASANACqI3h4g+Ss9ZxcZuvJI2ffDKrTfeXG82ATASAE3KsGpv3tjXSQ7OcrwMRRm8TJP26nWHzt/+wlvP2r9i5WR1nCQMivr+PUd/eM+xxWAb1m/uhYXBsQ3v+c2fSUhIQCckDbZ1wa6pOF2E3EMIZR7KsvQQi1B6LEPp6cDU9Tfs2njGYUfFQoCEdNU3X3/6HzML2UgAVnWQ06/9chGZRebOWUf1bBv+kidFz2sXQJIiSApw887MwO92vT8cl0WqlIeIUip109WrFr2ZSRFwAQJszcaOlAuZe+YqHDHT+ldLSSaT1BhiY2iutWH52AAFSfsOrps+MBqPQ0EWqRARfd1bTqozknMNbXZqMnfm0bPIPGA2auBYdEDsJujDN41d/rWxavPm84a//uutK9bWSRLJi69syo/UYjvxIEaX+6Ej5WKwPo7a0Yfu7kTMRutEdsRcNnICSa/4Rlcl699eX7W53hiSgVU7ZoRD7n58ahSu8qipJQ9iGe97bHJJsK6VRw/lQubKpcyVuZjH6pfEzdsG2hOB1Dvf23R3kwFwwkAjT7RG6LSYlMeG1CaCTbXj/wDz4Ru/m4WYO3Nn4ewERUesIiDfdenw+P6idSxsuWgUgNMBmCBEAXQhRESAhaaBzD936YpFYGn/NOHWC3On9yqfwkzNKFE4bUM6sjIZWTnUTemaesVyJ4gECMubUwq0WsGksEQouOOMRnPQ2p25CZCk6la0CT471ebQSEU2GQ040HQzi/B1W9L2RNjz8zdioY9+Y9WazfU3juRVZBXP1o5O0ILVAhOHBAc9Za9dVHWSAk4SDhHFvr2+9aJufqPE5LURzdaQFv73Rzt7n5yeORGLovzx9ftnpooQwneufbE1HgFTLE8/7YhZQcQEKV1wHGgV7U6o2pNLpBtlkkAHEHffVT1YFtERM/fJ1A6NVrWMYlakSGQzkQKAyfHSEcFw5prXV44ctcSNVIheupf+vT9OqEf1qssb6NWsI5C89Jz96raqojNXFjx3233uYGuwBrikOfXhELtLG0jzy8570uQWhQIqwZK3Pnzsgb92FhGkKwv6az2u2ti+/IudS64AQCSgNzu85OXizMOd5cezgck8hBBCaCbjK4cOblrx6vYznh8cnLFU1Qs++3r2+XuPTBY6ueun3TLqr4ZjBwaf+m2580qUETVJNl3DE+c0XhprUEbi+uO7bmjtAoxWsBaSemmCB1qtZFHf/bd2K/eKEYvM0K/FemO7/vKzzQd/0DgcG9OoRwxERnJiBCIkSEIgUVhSphbgYqAhaHT/3S+MP/jiNHsDnjLKABDejWzOi35B2Hj4LntjKnz6FndKSkAQrWVxxYzBKRTGgnC5GOGAitodjw/e/cw0AZJeZas3vCpZtrQirjBrT//Sptr1wIYzDUoDAE4PwRASKxLAXEmoWUxQamZG970QqoNeOa3FiTwFWG9f7a6r0/GDackksB6RlmRAqCtxt+DIqRBVqD2DW5+amM4XKOUlpNySYNbbZwde4i0Xhz2/yNpFGtiIXouYmYkWLJZigDbuv6+1b+e9/77/lbaAuZaypKVLR1Z5JhNBeu33dzQScvvHzNLwz0d2/+lHa8/iVW9bruiP7Gne/nxrqnB0SRHRY8CpBM9SeFJFzv4Dc4K+qxIW3siFXp4s5ZZOI3sNZs5HzJPWe2zu5qA7RYF5IUyXFg+zU4ItCr+SX/OX0q0vV5WwmEOtehpPYscpwU4Cn9+mhd70FvNzZEmYyv4L0+dfa4aL2voAAAAASUVORK5CYII=">Task
          for AI</button>
        <button data-view="suggestions" aria-pressed="false"
          class="flex h-[50px] items-center gap-2 rounded-[16px] border-2 border-transparent bg-[#1b1c1e] px-4 text-left text-sm hover:bg-[#242527] aria-pressed:border-[#008cff]"><img
            alt="" class="size-9 shrink-0"
            src="data:image/png;base64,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">Suggestions</button>
        <button id="history-toggle" aria-expanded="true" aria-controls="history"
          class="flex h-[50px] items-center gap-2 rounded-[16px] border-2 border-transparent bg-[#1b1c1e] px-4 text-left text-sm hover:bg-[#242527] aria-pressed:border-[#008cff]"><img
            alt="" class="size-9 shrink-0"
            src="data:image/png;base64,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">History</button>
      </nav>
      <details open class="px-5 pt-[18px] 2xl:px-[30px]">
        <summary class="cursor-pointer list-none text-sm text-neutral-400">General</summary><button
          data-demo="Leave feedback"
          class="flex h-[45px] w-full items-center gap-3 border-b border-white/10 text-left text-sm hover:text-[#008cff]"><img
            alt="" class="h-5 w-[21px] shrink-0"
            src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABUAAAAUCAIAAADtKeFkAAABOklEQVR4nLWUMZaEIAyGo28rvcTUWOtN9Dx6CQ4hdoqt1tJiLb222LIFM5FB3dn39m0qAv+XhJAHwL9aEAQfBK5DCCmKIkkSY4wlgyCwa2OM1SzLwhgTQvg8IaSqql/WVZblPM8AEOJWURR3akyO6zzPrXvwSZLcwW799l4oDi8Z18IwhFcj3EKep5cdXteVcw4AQgjbKs75tm1nceiFtK6Usq7rfd+HYWjbVmtd17WU8pzpiMcYw2cDAK11HMd46rnwauHb/RE2xnjqKIrgapwOft93jHLZFPcVtNY+33UdJr8rCjenafL5vu+VUmfSPpsbRSnVNM1T4xWZZVme54/Hw7qccyzVmlIKhx8AvryE0zSlaWp5Suk4jueZAacXb7wrpZQOw3AmPeX1/P4MX9jHf+Kvht+Jt/8NUwCw9wH4al8AAAAASUVORK5CYII=">Leave
          feedback</button>
        <button data-open-pro aria-haspopup="dialog"
          class="flex h-[45px] w-full items-center gap-3 border-b border-white/10 text-left text-sm hover:text-[#008cff]"><img
            alt="" class="h-5 w-[21px] shrink-0"
            src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABUAAAAUCAIAAADtKeFkAAABBklEQVR4nMWSLZKGMAyGk5116KLBgqUeNBos5RLoXgIsB8CjuUSx3ISsCNtly8/HN7Mz+5pm0jz5aQPw/0LEP4lxpbXWWt+n+LiChRDxt9hDRG/wZVmykSTJVfEfXkophNhfRFHERpZl++JBEKRpasM++WiaBgD6vh/HERGllL7v85XneXEcG2MAIM9zpRQRTdN00n9d11VVERH3bFUUBQAopZRSziybNQyDdS3LEoahM6fj5IxufdYRtk5EdH7hhL9ZFSJCxH3ACb+u6xVvs5zz+8Sn23LUL37PHKd4ur9X87+3vw+18bxe9+LHB4B5nm2PG9913csU/PnGmLZtH77ui3QA8AVZg17N8BvJ7wAAAABJRU5ErkJggg==">Upgrade
          to pro</button>
        <button data-demo="Restore purchase"
          class="flex h-[45px] w-full items-center gap-3 border-b border-white/10 text-left text-sm hover:text-[#008cff]"><img
            alt="" class="h-5 w-[21px] shrink-0"
            src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABUAAAAUCAIAAADtKeFkAAABlUlEQVR4nNVSobbiMBC9fWddNLFtbaMbHZBwcIDlA9Dx1fhqDrpIigR8dLGNTjWxXTF78vr6WPacde+qZDJ35t7JAD8b0fCitU6SRGsdx7GUUkrJOQfQtq21tqqqruve8auqAnC9Xmez2ctu5/P5eDz+g09omuZyuVhrGWOTyUQplec5aSmKwntPaR9fikV/yj2fT0p1zrVta4zZ7/dlWXrv0zRdr9ch8wufaAAYY0KIJEmoaN/3AO73++FwALBcLrMse6Gfcx4euq5rmub7CIqiEEJ8H8QYQWE4EJRSp9OpLMuxfqWUUipcSfPwQGiapu97+lcAv8LDbrcD8Hg8nHNvdDHGhtfP/kSL4/idK4CGaq0d840xABaLRYiQ85F/2oK/8oUQQgiKkPOhf6WUlBKDTfsIrWjhAGitKWmEPM+32y2Auq7DjKKwHgAYY0VRkMPb7WaMcc5577Msm06npMtaq7X+9DhqwhjbbDbz+XwU7/s+iqK6rquqCms65gctnPPVapWmKWlxzhljjDEvN/I/Qf/yG74LxmKWDtU6AAAAAElFTkSuQmCC">Restore
          purchase</button>
        <button data-demo="Language"
          class="flex h-[45px] w-full items-center gap-3 border-b border-white/10 text-left text-sm hover:text-[#008cff]"><img
            alt="" class="h-5 w-[21px] shrink-0"
            src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABUAAAAUCAIAAADtKeFkAAACC0lEQVR4nL2TMbCiMBCGl5uroIbW0CaWgiXaGkqh1lZ7a2us7bEllkJNHewkdSgdaEVLrsDh+dT37ubm5rZKdvPP7v9NFuA/hKIo/0DwPvmawhhblmXbtmEYACClLIqCMVZV1W/0qqp6nue6LgA0TXO73dpkWz0cDrvd7jt9EASmaWZZJqX0fT8MQ1VVfd+PosgwjNFoJKVcr9fX67WT/OhOs9nMNM39fr/ZbIbDYVVVcRwnSXK9Xgkh2+2WMWaapud5jy3vel3XKaVCiNPpNBgMer1eWZYYY4RQnueEEMuy8jyXUrquSwjpcN7nXywW4/H4Fc+HT0VpmuYVxM+2ZppmVVVRFAGAbduWZYVhWNd1+2i5XHLOOecAQCm1bfuTvmkahFCapmmatl5s247juGs+n8/rum6rCCFK6Rt+fxjdUB/9AaAsS0KI4zjtLE3TUEovlwsAaJqmqqqqqo7jAIBlWUVRdDju/Gazmeu6HaHv+aVput1uP/XPsoxSWhRFGIaapq1WK855i2A6nfb7/SAI6rr2PI8Qwhh79i+ESJIEIYQx5pzneY4xllIKIQzDKIqCc44xJoTEcVyW5bN/AIiiCGPs+76u60IIQgil9Ha76brOGGs/SDvgo6Pn/ZvP55PJ5BG1pmntNY5jxtgT/zf7axiG53kIIYSQoijn8/l4PGZZJoT4iu7fxy/1WwwgAcTZaQAAAABJRU5ErkJggg==">Language</button>
        <button data-demo="Support"
          class="flex h-[45px] w-full items-center gap-3 border-b border-white/10 text-left text-sm hover:text-[#008cff]"><img
            alt="" class="h-5 w-[21px] shrink-0"
            src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABUAAAAUCAIAAADtKeFkAAABbUlEQVR4nK1TLZPCMBBNKjeWxLYgwcJg62tpdP4EaNDoDrLVVIOuTnRjAQs62JzIXa6TtjcneGqz2bfvbT4Q+jgwxp9vOiYzLAUAWZYtl8vZbIYQut1u1+tVSvl+v8Mu/a6TyWS/379er6ZptNaEkDiOOefWWpf/yxWltCgKznl/i3NeFAVjrJuMgqI8z7XWdV33+efz+fF4bDabUXFCSF3XSZKMFSwWi7IsAWBYP45jY8z9fh/jt20bRVF3hNC/MWbU3k8BpXSAv1qtdrsdY+x4PHYdegDA4XCglAoh0jQN+UIIQghCKEkSv406z3G9Xs/nc4QQY0wIEfK7U02nUx9ba13gyA5OCfXn99X//AUh39GMMb6Rx+DR/vLbtvXx4BUqpXwspfzW8ynGWJ7nhBApZdM0GGNrLaXU3ZbWGgBOp9Pz+VRKXS4XZ2d0SIwxAFRV5ZZlWaZpijHebrfD/gO4+f1vy7JMKRWQP4Av0b+RxqSV570AAAAASUVORK5CYII=">Support</button>
        <button data-demo="Share app"
          class="flex h-[45px] w-full items-center gap-3 border-b border-white/10 text-left text-sm hover:text-[#008cff]"><img
            alt="" class="h-5 w-[21px] shrink-0"
            src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABUAAAAUCAIAAADtKeFkAAABYElEQVR4nL2UIZDCMBBFU2SDLZZgqY6vbgcZdD266Ho0mqDrkZ34WrY2gw6SpjInMpf2aO4OZm5u1e7Pvsn+zUwQ+rcIgsAjvghnWcYYm8/ndV1zzrXWb/BJkux2O1cCQFmWNp+9whNCbGKMCYLAlX5+6vPxeLgjY0zf9wM/7TbGuDwMQ8bYZrO53+9OrOt6uGxMhmFIKVVKtW2LEKKU5nneNE1VVRjjNE0xxkIIAPDwhJCyLDHGCCEppd3w+XyWUk49evjD4bBcLp0dIcTxeLSGn5mROOyPEDKbDaXtmMJP4gAAwPggjuP1ev3t2J9jDvOvVquiKKIossO3bcsYk1JyzpVSURSlaYoQut1uQgiPf3et1trtLEmS7XZ7vV7jOF4sFlY8nU6Xy8XPe2O/31NKXdl1XZ7nz/5/iK7rxp7tG7/BW8Nuu2P/L/EAUFWVUkprDQCcc+9f8CV+7/iT+AAtCaKFKkHDoQAAAABJRU5ErkJggg==">Share
          app</button>
        <button data-demo="More apps"
          class="flex h-[45px] w-full items-center gap-3 border-b border-white/10 text-left text-sm hover:text-[#008cff]"><img
            alt="" class="h-5 w-[21px] shrink-0"
            src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABUAAAAUCAIAAADtKeFkAAABS0lEQVR4nL2TIbODMAzH090UswMNFs3QeDRoPgU6aDQ3jd3sbnY3CxpNsTssRfJEdl2Ox9ieeTFpk/6S9H8twH+aEGIeIZckSRiGPHG5XMqyNE0zyzLTNHV8mqbj8Xi73Wi7ITeDAcD3fQCwLIvDQgghhOu6OrLRVRcHnsV/H9u8u9g6NufXbaX6V/yKbcldr1fP86gVTXu/3wGg6zoppWEYnKmq6tvxPh54JgzDsG2bJ/q+fzweehuG4X6/P51O4zgu8EVRWJbFE03TICKtoyiK4xgA2rZFRKWUPvbUj8M0rX42GgYAx3EQkcvxQf8gCAjWEjiOk6bpGs9fixZFB4UQfNgXvyjy+XyWUnJ+GIY8z+e8Uoq3naaJRBqGARGllFRdKYWIbdu+upLzff9wOPDOVVXVdU3r3W6HiPSXOTw3+p5v06s3/TNDkR+QPYkGQ0N2HQAAAABJRU5ErkJggg==">More
          apps</button>
        <p class="pt-1 text-sm text-neutral-400">Legal</p>
        <button data-demo="Terms of use"
          class="flex h-[45px] w-full items-center gap-3 border-b border-white/10 text-left text-sm hover:text-[#008cff]"><img
            alt="" class="h-5 w-[21px] shrink-0"
            src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABUAAAAUCAIAAADtKeFkAAABkklEQVR4nM1SIZDqMBDd3HyVQdJFtrWJDvr76qLRgC0WPBoPtrUUHKBbnVoGSwYHBZcvws+EXu/s3ZpsNvv27XsTgJ8NYo4gCMbjcRAEb2+EaK0B4HQ6LRYLpdRn/Ic5kiQJw7DxZsAAEIbhaDRq5X/hEdF2twYittb/uJeyLPM8b3QMh8OGri/x3W6XMaa1JoTYIqUUHC3f4Xu9HufcXo1/nU7H5G6ntfYNXxTFcrlsMERRBABVVblFu85rapZlretlWZamKWNMCAEA5/P5eDx+ub/r33Q63e/3m81mPp+7ouI4ns1m1+vVrPDh4n3f//s/KKW73W4wGHDOCSFKqbIsAQARJ5OJ3f+NHxE9zzNWFUVxv9+NeK314XCQUhoVnHPOuZSyyQ+OsXVd+77fagoAeJ7Xwm9HmMT98EIII8RMv91upv7ir+u6MYUxppSSUhqAlHK73Zrc1N/wq9WqwY+IQoj1ev18PgEgiqIkSUxDnuePx+PVbGGUUvPV3LhcLogYx3G/36eUVlWVpqkl/wXxD0m6utfnvObvAAAAAElFTkSuQmCC">Terms
          of use</button>
        <button data-demo="Privacy policy"
          class="flex h-[45px] w-full items-center gap-3 border-b border-white/10 text-left text-sm hover:text-[#008cff]"><img
            alt="" class="h-5 w-[21px] shrink-0"
            src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABUAAAAUCAIAAADtKeFkAAABTUlEQVR4nMWSoZKDMBCGs506sEGnlmhqQbfV6Oj2JXgJfLFEtzoeW2Kb2sRSJJzIDM3RFHF3M/eLTJLNt7vZXYT+WQAwrX+pOI7LsjwejxjjBe8eQxzHh8MhSRJ71FoLIYQQxpglfr/fE0KSJAmCwBuqbdv7/S6lbJoGAMZxRAitJzNjbPlHlFJKaRiGTdNYGCG0+mX9VtbT5M8KAIwx5/NZCLHMr7234zjWdW1hjDGl9GP8adf3vWvAGM82Vl3X+XmllJv/drtFCBFCoihygcfj4edvt5ubvz0qpWZ5SSn9/PV6dQ2bzSZN0zRNbcK2QW3baq3dZ6+2AQBjbLfbuTezvpxOpxn/im9r7g7pMAzuU875DP7GA8Dz+SyKwhhjw7pDJYSo6xq9yTN2URQVReG27XK5VFU1+8tH3irLsjzPtdaccynlO/xenZ/oC9GRoxTOYbjSAAAAAElFTkSuQmCC">Privacy
          policy</button>
      </details>
      <button data-open-pro aria-haspopup="dialog" aria-label="Upgrade to PRO"
        class="mx-auto my-3 block max-w-[90%] hover:brightness-110"><img alt="" class="w-[241px]"
          src="data:image/png;base64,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"></button>
    </aside>

    <main class="flex min-w-0 flex-col gap-5 px-4 pb-8 pt-5 sm:px-[30px] md:min-h-dvh 2xl:pb-[62px] 2xl:pt-[35px]">
      <header id="model-header"
        class="flex min-h-[80px] flex-wrap items-center justify-between gap-2 rounded-[30px] bg-black px-[14px] py-2">
        <h2 id="heading" class="sr-only">Ask AI with Text</h2>
        <div id="models" role="group" aria-label="Demo model selector"
          class="flex gap-1 rounded-[16px] border border-neutral-500 bg-[#1b1c1e] p-1.5">
          <button aria-pressed="true"
            class="rounded-[10px] px-3 py-2 text-sm font-bold hover:bg-white/10 aria-pressed:bg-[#008cff] sm:px-[14px] sm:text-base">GPT-3.5</button>
          <button aria-pressed="false" data-open-pro data-pro-model="GPT-4" aria-haspopup="dialog"
            class="rounded-[10px] px-3 py-2 text-sm font-bold hover:bg-white/10 aria-pressed:bg-[#008cff] sm:px-[14px] sm:text-base">GPT-4</button>
          <button aria-pressed="false" data-open-pro data-pro-model="GPT-4o" aria-haspopup="dialog"
            class="rounded-[10px] px-3 py-2 text-sm font-bold hover:bg-white/10 aria-pressed:bg-[#008cff] sm:px-[14px] sm:text-base">GPT-4o</button>
        </div>
        @php
          $authProfile = auth()->user() ?: session('google_user');
          $authName = data_get($authProfile, 'name');
          $authEmail = data_get($authProfile, 'email');
          $authAvatar = data_get($authProfile, 'avatar');
        @endphp
        <div class="flex flex-wrap items-center gap-2 sm:gap-3">
          @if ($authEmail)
            <div class="flex items-center gap-2 rounded-[14px] border border-white/15 bg-[#1b1c1e] px-3 py-1.5 text-sm">
              @if ($authAvatar)
                <img src="{{ $authAvatar }}" alt="{{ $authName }}" referrerpolicy="no-referrer" class="size-7 rounded-full object-cover">
              @else
                <span class="grid size-7 place-items-center rounded-full bg-[#008cff] text-xs font-bold text-white">{{ strtoupper(substr((string) ($authName ?: $authEmail), 0, 1)) }}</span>
              @endif
              <div class="hidden min-w-0 max-w-[140px] sm:block">
                <p class="truncate text-xs font-semibold leading-tight text-white">{{ $authName }}</p>
                <p class="truncate text-[11px] leading-tight text-neutral-400">{{ $authEmail }}</p>
              </div>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="rounded-lg bg-white/10 px-2.5 py-1 text-xs font-semibold text-neutral-200 hover:bg-white/20">Sign out</button>
              </form>
            </div>
          @else
            <a href="{{ route('auth.google.redirect') }}"
              class="inline-flex h-10 items-center gap-2 rounded-[14px] border border-white/15 bg-[#1b1c1e] px-3.5 text-xs font-semibold text-white transition hover:border-[#008cff] hover:bg-[#242527] sm:h-[50px] sm:px-4 sm:text-sm">
              <svg class="size-4 shrink-0 sm:size-5" viewBox="0 0 24 24" aria-hidden="true">
                <path fill="#EA4335" d="M12 10.2v3.9h5.5c-.2 1.2-1.4 3.6-5.5 3.6-3.3 0-6-2.7-6-6s2.7-6 6-6c1.9 0 3.1.8 3.9 1.5l2.6-2.5C16.8 3.1 14.6 2.2 12 2.2 6.6 2.2 2.2 6.6 2.2 12s4.4 9.8 9.8 9.8c5.7 0 9.4-4 9.4-9.6 0-.6-.1-1.1-.2-1.6H12z"/>
                <path fill="#34A853" d="M3.3 7.3l3.2 2.3C7.4 7.7 9.5 6.2 12 6.2c1.9 0 3.1.8 3.9 1.5l2.6-2.5C16.8 3.1 14.6 2.2 12 2.2 8.2 2.2 4.9 4.4 3.3 7.3z"/>
                <path fill="#FBBC05" d="M12 21.8c2.6 0 4.8-.9 6.4-2.4l-3-2.5c-.8.6-1.9 1-3.4 1-2.6 0-4.8-1.7-5.6-4.1l-3.2 2.5c1.6 3.2 4.9 5.5 8.8 5.5z"/>
                <path fill="#4285F4" d="M21.4 12.2c0-.6-.1-1.1-.2-1.6H12v3.9h5.5c-.3 1.4-1.1 2.4-2.1 3.1l3 2.5c1.8-1.7 3-4.1 3-7.9z"/>
              </svg>
              <span>Sign in with Google</span>
            </a>
          @endif
          <button data-open-pro aria-haspopup="dialog" aria-label="Pro" class="rounded-[17px] hover:brightness-110"><img alt=""
              class="h-10 w-auto sm:h-[50px]"
              src="data:image/png;base64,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"></button>
        </div>
      </header>
      @if (session('auth_error'))
        <div role="alert" class="rounded-2xl border border-red-500/40 bg-red-950/50 px-4 py-3 text-sm text-red-200">
          {{ session('auth_error') }}
        </div>
      @elseif (session('auth_status'))
        <div role="status" class="rounded-2xl border border-emerald-500/40 bg-emerald-950/50 px-4 py-3 text-sm text-emerald-200">
          {{ session('auth_status') }}
        </div>
      @endif

      <div id="workspace"
        class="grid min-h-0 flex-1 gap-5 xl:gap-[30px] xl:grid-cols-[minmax(0,1fr)_minmax(245px,26.24%)]">
        <section id="chat" aria-label="Conversation" class="flex min-h-[60vh] min-w-0 flex-col self-stretch">
          <div id="messages" role="log" class="flex max-h-[69dvh] min-h-40 flex-1 flex-col gap-10 overflow-y-auto">
          </div>
          <form id="chat-form"
            class="flex min-h-[90px] items-center gap-2 rounded-[16px] border bg-[#1b1c1e] px-4 sm:gap-[14px] sm:px-7 border-[#008cff] shadow-[0_0_13px_#008cff66]">
            <input id="message" aria-label="Ask anything" required autocomplete="off" placeholder="Ask anything"
              class="min-w-0 flex-1 bg-transparent text-lg placeholder:text-[#d2d2d2] focus-visible:outline-[#008cff] sm:text-[24px]">
            <button type="button" data-demo="Voice input" aria-label="Voice input"
              class="shrink-0 hover:brightness-125"><img alt="" class="w-7 sm:w-[36px]"
                src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACIAAAAmCAIAAAAutN6DAAADNUlEQVR4nMVWMWzTUBB932KzO1I7ArEka+XMVGw0HzZIGCubEYWJprSdqqoTlM6hbFDWOkWw2FSMLowJjNgwNl+MdVZ/ht/8Oo5jJ6UVpyhynLt79/7dvzty4+YtXL0oFzPjnM/k4YIwhJDhYzyKmi3XCj1yzgkhBDBN07KWK5WKpmlRFPV6P1zX9Y+PR1EnhFWYGwKoqrq9vVWtVoXHZOye57Xbe1EU5dMpgOGcK4S8efO6UqlIZimi3e73VqsFIAdpYm5EyAohlmUJDIwdjvhpmgv1eh0AGbXNg5Gq0iOlS5OjPNNsNB4mHY6nKoNNMhbTNHVdz4cBYBiGruvgCiZUXRqGj8aiaVphFUkkTmIgztQvYKOq6jQYhZIBI8JJfl8JjJDCi305MJcrE3Mj2VwKrYLc4JLS858OjWT8e6YjaKXa2gVhRvMQB0EgJgqGSUp1aClRFM0AI4QMafUZS9pLQil9xlgQhuexFrZOAE+bzS9fjur1ByJGxzmUpyQJpUwcxxEPtmV9+vjhsW0XwJBhS7ZtW9M0AE6nc3LCcgiFYXjgHAIwdL1Wu6uq6uKd28VsfP8rgLm5uUa9LgittFqMsUxCvd6Pzc0tAIQrlNJSqQQgCIJ09KnpSYBSqbS31xZUVlZWu70eAIKYUtpoNMrl8hCg53me5x0JXrRW29hY45wzxp6trPb7/TwYQAHiR41Gs/lEUNnZ2fV9P5lTXdcHg0GyNGq12sb6cwBAvLOz63pHBWykrK2v3qf3xBE5jnPgHDLGyHnFK0AsthHbtuX03N/ff/vu/bi3vJXjabMp7TnBZ9frdr8zxk76fcMwSoaxuLhomgti9HHOJ2EUwBCAUmrbtq5fn6QjZDAYvHj5yvd9aZi6OBkwop3ILdAwDEoppUvz8/PyvVRm7I/rup1O5zSKMOwRU8GMi9jWyuVytVq1rGWxdbbbez+D4Nfw8vNR/dQVHr832aOBA0EYOo4jCiyKItfzwvA3B8SHJNquoqSdjDuN82hlvhRjMPHvVD0tR0jaJMZ0c282GA5A4ZzgdBDNZD7z9PTcIwDH/reZrKaqtH+Xi+wCqdXnSmDknZhpI/gLxP9/myh6ppgAAAAASUVORK5CYII="></button><button
              type="button" data-view="image" aria-pressed="false" aria-label="Ask by Image" class="shrink-0 hover:brightness-125"><img
                alt="" class="w-7 sm:w-[36px]"
                src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACcAAAAmCAIAAADInRXHAAAECUlEQVR4nL1XsXLbRhB9C6tGeotw2oQc1wHYJ5RrDTluE4pprUM+gMyk9YCjWmbqCGR6MXVGyKTNgGptgXLK2EhaYVMceDgeDpRkOdnBcA7L3X27e7t7B9pvPcH/To5aMbN1/WHWAEc3QtucveoPolKcSIkzs+Lf05FCf2EAKCoIizgzA/IBkVpTw1OZ5hu1FkJcr6+Gw6HVoz3jnZkdona77bquYhJRPeeSeXl5+de7d47jqKwQwMzd4AsA3SCYzWZbWgBvZRgAcHBwEEUvFaSeYSslSdIfPFc+0cYh+eq6Ltm2Zk+XFkKE4bERkJEJg1PtOrND5Pt+EARA4XkegFbrsRACKJLffk+SBBsP6PG+R0QEeJ53cfErgDzP4zherVY1Fy1FsFwu3+e5cmq9vrJlBHmetztPq1iVs0IIufiq92y9XhuR1aPUOI6sWCJKkiQIgjrq+fm5nmpSU2KV/uG67vn5L6PRqLRrdbuZaKNFwHx+5vt+kiSDwXOGw3xT1ZpMmqwFWUGr1apqGy0sK4zkG+OFZLOVTLkpVafKhXNrlRoCWxNHuq+PkU2P5XkOIMsyQ6Vghr6vTXhBEHS73cX87Cq7lhiyU5U3Vr8n3/+Qpul8/jPXGgF6hg0i4JHjHPS+XMzPQvHi4uKi3W7r4RpJ0w3KKKfTE1mVdQgHttFDG1Hf95Var9ezmsD2XFSkF4cRrmM4biis12+xyWGaplYTruuOx+Oj4dcAjKHftH079xWYzWae5/m+v1gslstlfSNd113M5+32ZwDanadhGGp96TAXAFqtVpZlMqNS0Zz+0NpO/o4nE2KHiBw8YhT6dnziunEcS0gAg/7hOnsTTU8AMBNRIZlRFMlxveukK/tV3zyHC9wwFSpQZiZgMpl0Op/rumEYht8dozwhIQMFYAwsC2oZcUOPlmpEURT1+4d1xfBYhOKFVUuRJcN1+HqFj8djK2QJHIYAptOTJtjGWLG5KpguMwshhmXFNlIYhoaMPj4bY5VnnxAiy7JoOlVMEYbGGdxEk8kkz/+pDGrj044qIeP4J1kLnueJMASzgrx1ekuKopdpmtaF7ag6JDP3+4cF8995fnT0je74XajT6aC2TXXU4om3LyGljxJg0D+8O5IkPURzIhqiruuenp7KKHXR+0LWPdAX5V2CiLKr1w+xeyu1vE/V2jF8qXv3cLIMmSZRNegfjlqfMxWqOoHr2A8ndUqaqHG8+CgAVlK3axl0hTqbzerhfpQMZ1k2VdNN3hGV9fd5Pjz6Nlu/1RUekmF1WRyNRll2DS2Gra/mNE0Hg0Ecx3rQHxzu9fWfr1792Os9S9NLbIZw2a/yO6fu5o5b5x1JqVm+6axGmybZvWhHinadr/8d/Qs9EDh2jUkj7wAAAABJRU5ErkJggg=="></button><button
              aria-label="Submit" class="shrink-0 hover:brightness-125"><img alt="" class="w-7 sm:w-[36px]"
                src="data:image/png;base64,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"></button>
          </form>
          <form id="suggestion-form" hidden
            class="flex min-h-[90px] items-center gap-2 rounded-[16px] border bg-[#1b1c1e] px-4 sm:gap-[14px] sm:px-7 border-[#008cff] shadow-[0_0_13px_#008cff66]">
            <input id="suggestion-message" aria-label="Ask anything" required autocomplete="off" placeholder="Ask anything"
              class="min-w-0 flex-1 bg-transparent text-lg placeholder:text-[#d2d2d2] focus-visible:outline-[#008cff] sm:text-[24px]">
            <button
              type="button" data-view="image" aria-pressed="false" aria-label="Ask by Image" class="shrink-0 hover:brightness-125"><img
                alt="" class="w-7 sm:w-[36px]"
                src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACcAAAAmCAIAAADInRXHAAAECUlEQVR4nL1XsXLbRhB9C6tGeotw2oQc1wHYJ5RrDTluE4pprUM+gMyk9YCjWmbqCGR6MXVGyKTNgGptgXLK2EhaYVMceDgeDpRkOdnBcA7L3X27e7t7B9pvPcH/To5aMbN1/WHWAEc3QtucveoPolKcSIkzs+Lf05FCf2EAKCoIizgzA/IBkVpTw1OZ5hu1FkJcr6+Gw6HVoz3jnZkdona77bquYhJRPeeSeXl5+de7d47jqKwQwMzd4AsA3SCYzWZbWgBvZRgAcHBwEEUvFaSeYSslSdIfPFc+0cYh+eq6Ltm2Zk+XFkKE4bERkJEJg1PtOrND5Pt+EARA4XkegFbrsRACKJLffk+SBBsP6PG+R0QEeJ53cfErgDzP4zherVY1Fy1FsFwu3+e5cmq9vrJlBHmetztPq1iVs0IIufiq92y9XhuR1aPUOI6sWCJKkiQIgjrq+fm5nmpSU2KV/uG67vn5L6PRqLRrdbuZaKNFwHx+5vt+kiSDwXOGw3xT1ZpMmqwFWUGr1apqGy0sK4zkG+OFZLOVTLkpVafKhXNrlRoCWxNHuq+PkU2P5XkOIMsyQ6Vghr6vTXhBEHS73cX87Cq7lhiyU5U3Vr8n3/+Qpul8/jPXGgF6hg0i4JHjHPS+XMzPQvHi4uKi3W7r4RpJ0w3KKKfTE1mVdQgHttFDG1Hf95Var9ezmsD2XFSkF4cRrmM4biis12+xyWGaplYTruuOx+Oj4dcAjKHftH079xWYzWae5/m+v1gslstlfSNd113M5+32ZwDanadhGGp96TAXAFqtVpZlMqNS0Zz+0NpO/o4nE2KHiBw8YhT6dnziunEcS0gAg/7hOnsTTU8AMBNRIZlRFMlxveukK/tV3zyHC9wwFSpQZiZgMpl0Op/rumEYht8dozwhIQMFYAwsC2oZcUOPlmpEURT1+4d1xfBYhOKFVUuRJcN1+HqFj8djK2QJHIYAptOTJtjGWLG5KpguMwshhmXFNlIYhoaMPj4bY5VnnxAiy7JoOlVMEYbGGdxEk8kkz/+pDGrj044qIeP4J1kLnueJMASzgrx1ekuKopdpmtaF7ag6JDP3+4cF8995fnT0je74XajT6aC2TXXU4om3LyGljxJg0D+8O5IkPURzIhqiruuenp7KKHXR+0LWPdAX5V2CiLKr1w+xeyu1vE/V2jF8qXv3cLIMmSZRNegfjlqfMxWqOoHr2A8ndUqaqHG8+CgAVlK3axl0hTqbzerhfpQMZ1k2VdNN3hGV9fd5Pjz6Nlu/1RUekmF1WRyNRll2DS2Gra/mNE0Hg0Ecx3rQHxzu9fWfr1792Os9S9NLbIZw2a/yO6fu5o5b5x1JqVm+6axGmybZvWhHinadr/8d/Qs9EDh2jUkj7wAAAABJRU5ErkJggg=="></button><button
              aria-label="Submit" class="shrink-0 hover:brightness-125"><img alt="" class="w-7 sm:w-[36px]"
                src="data:image/png;base64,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"></button>
          </form>
        <form id="voice-form" hidden class="relative mt-4 min-h-[256px] shrink-0 rounded-[16px] border border-[#414141] bg-[#1b1c1e] p-5 aria-[busy=true]:opacity-75 focus-within:border-[#008cff] focus-within:shadow-[0_0_13px_#008cff66] sm:p-[29px]">
          <div class="flex items-start gap-4">
            <textarea id="transcript" rows="4" aria-label="Voice transcript" placeholder="Tap on mic and start speaking...." class="min-w-0 flex-1 resize-y bg-transparent text-lg leading-[1.2] outline-none placeholder:text-[#d2d2d2] sm:text-[24px]"></textarea>
            <button id="voice-send" hidden aria-label="Send transcript" class="shrink-0 rounded-lg px-2 text-4xl text-[#008cff] hover:brightness-125 disabled:opacity-40">➤</button>
          </div>
          <div class="mt-3 flex items-end justify-between gap-3">
            <div id="transcript-actions" hidden class="flex gap-2">
              <button type="button" id="voice-copy" class="rounded-xl bg-[#252628] px-4 py-3 text-[#ddd] hover:bg-[#333]">Copy</button>
              <button type="button" id="voice-share" class="rounded-xl bg-[#252628] px-4 py-3 text-[#ddd] hover:bg-[#333]">Share</button>
            </div>
            <button type="button" id="voice-mic" aria-label="Start microphone" aria-pressed="false" class="ml-auto grid size-16 shrink-0 place-items-center rounded-[17px] bg-[#008cff] text-white aria-pressed:bg-[#b91c1c] aria-pressed:ring-2 aria-pressed:ring-red-300 disabled:opacity-40 sm:size-20">
              <span aria-hidden="true" class="relative block h-8 w-7 rounded-b-full border-[3px] border-t-0 border-white before:absolute before:-top-2 before:left-1/2 before:h-7 before:w-3.5 before:-translate-x-1/2 before:rounded-full before:bg-white after:absolute after:-bottom-2 after:left-1/2 after:h-2 after:w-[3px] after:-translate-x-1/2 after:bg-white"></span>
            </button>
          </div>
          <p id="voice-status" role="status" class="sr-only"></p>
        </form>
        <form id="image-form" hidden class="mt-auto rounded-[16px] border border-[#008cff] bg-[#1b1c1e] p-5 shadow-[0_0_13px_#008cff66] sm:p-[29px]">
          <div id="image-attachment" hidden class="mb-6 flex flex-wrap items-start gap-3">
            <img id="image-preview" alt="Selected photo" class="size-36 border border-neutral-500 object-contain sm:size-[205px]">
            <button id="image-remove" type="button" class="rounded-lg bg-neutral-800 px-3 py-2 text-sm">Remove</button>
          </div>
          <div class="flex items-end gap-4">
            <textarea id="image-question" required rows="1" aria-label="Question about the photo" placeholder="Ask anything" class="min-w-0 flex-1 resize-y bg-transparent py-2 text-lg placeholder:text-[#d2d2d2] sm:text-[24px]"></textarea>
            <button id="image-add" type="button" aria-label="Upload photo" class="rounded-lg px-2 text-3xl hover:bg-white/10">▧</button>
            <button id="image-send" aria-label="Send question" class="rounded-lg px-2 text-4xl text-[#008cff] disabled:opacity-40">➤</button>
          </div>
          <p id="image-status" role="status" class="mt-2 text-sm text-neutral-300 empty:hidden"></p>
        </form>
      </section>

        <aside id="history" aria-label="Chat history"
          class="flex min-w-0 flex-col gap-[10px] rounded-[30px] border border-[#414141] bg-[#1b1c1e] p-[19px]">
          <ul id="chat-list" class="flex flex-1 flex-col gap-[15px]"></ul>
          <button id="new-chat"
            class="min-h-[68px] rounded-[22px] bg-[#008cff] px-5 text-left text-[24px] font-bold hover:brightness-110">⊕
            New Chat</button>
          <button id="clear"
            class="min-h-[68px] rounded-[22px] bg-black px-5 text-left text-[24px] hover:bg-[#151515]">⌫ Clear
            all</button>
        </aside>

        <section id="tasks" hidden aria-label="Task for AI" class="min-w-0 pt-3">
          <h2 class="mb-4 text-[26px] text-neutral-400">Categories</h2>
          <div id="task-categories" role="group" aria-label="Task categories" class="flex flex-wrap gap-4 xl:gap-5"></div>
          <h2 class="mb-4 mt-9 text-[26px] text-neutral-400">Prompts</h2>
          <div id="task-prompts" class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3"></div>
          <div id="task-links" class="mt-5"></div>
        </section>
        <section id="suggestions" hidden aria-labelledby="suggestions-title" class="min-w-0 pt-3">
          <h2 id="suggestions-title" class="mb-2 text-[26px] text-neutral-400">Suggestions</h2>
          <div id="suggestion-groups" class="grid gap-4 lg:grid-cols-2 lg:gap-12 2xl:gap-24 2xl:pr-[74px]"></div>
        </section>
        <section id="names" hidden aria-label="Business name generator"
          class="flex min-h-[68vh] flex-col gap-6 self-stretch xl:gap-[72px]">
          <div class="grid flex-1 place-content-center gap-5 pt-12 text-center">
            <p class="text-[28px] text-[#bcbcbc] sm:text-[36px]">Generate Name with AI...</p>
            <ul id="results" aria-live="polite" class="grid gap-2 text-cyan-200 sm:grid-cols-3"></ul>
          </div>
          <div id="categories" role="group" aria-label="Business category"
            class="grid grid-cols-2 gap-3 xl:flex xl:justify-between xl:px-[15px]"></div>
          <form id="name-form"
            class="flex min-h-[90px] items-center gap-2 rounded-[16px] border bg-[#1b1c1e] px-4 sm:gap-[14px] sm:px-7 border-[#414141]">
            <input id="description" aria-label="Describe your Business in a few words..." required autocomplete="off"
              placeholder="Describe your Business in a few words..."
              class="min-w-0 flex-1 bg-transparent text-lg placeholder:text-[#d2d2d2] focus-visible:outline-[#008cff] sm:text-[24px]">
            <button type="button" data-demo="Voice input" aria-label="Voice input"
              class="shrink-0 hover:brightness-125"><img alt="" class="w-7 sm:w-[36px]"
                src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACIAAAAmCAIAAAAutN6DAAADNUlEQVR4nMVWMWzTUBB932KzO1I7ArEka+XMVGw0HzZIGCubEYWJprSdqqoTlM6hbFDWOkWw2FSMLowJjNgwNl+MdVZ/ht/8Oo5jJ6UVpyhynLt79/7dvzty4+YtXL0oFzPjnM/k4YIwhJDhYzyKmi3XCj1yzgkhBDBN07KWK5WKpmlRFPV6P1zX9Y+PR1EnhFWYGwKoqrq9vVWtVoXHZOye57Xbe1EU5dMpgOGcK4S8efO6UqlIZimi3e73VqsFIAdpYm5EyAohlmUJDIwdjvhpmgv1eh0AGbXNg5Gq0iOlS5OjPNNsNB4mHY6nKoNNMhbTNHVdz4cBYBiGruvgCiZUXRqGj8aiaVphFUkkTmIgztQvYKOq6jQYhZIBI8JJfl8JjJDCi305MJcrE3Mj2VwKrYLc4JLS858OjWT8e6YjaKXa2gVhRvMQB0EgJgqGSUp1aClRFM0AI4QMafUZS9pLQil9xlgQhuexFrZOAE+bzS9fjur1ByJGxzmUpyQJpUwcxxEPtmV9+vjhsW0XwJBhS7ZtW9M0AE6nc3LCcgiFYXjgHAIwdL1Wu6uq6uKd28VsfP8rgLm5uUa9LgittFqMsUxCvd6Pzc0tAIQrlNJSqQQgCIJ09KnpSYBSqbS31xZUVlZWu70eAIKYUtpoNMrl8hCg53me5x0JXrRW29hY45wzxp6trPb7/TwYQAHiR41Gs/lEUNnZ2fV9P5lTXdcHg0GyNGq12sb6cwBAvLOz63pHBWykrK2v3qf3xBE5jnPgHDLGyHnFK0AsthHbtuX03N/ff/vu/bi3vJXjabMp7TnBZ9frdr8zxk76fcMwSoaxuLhomgti9HHOJ2EUwBCAUmrbtq5fn6QjZDAYvHj5yvd9aZi6OBkwop3ILdAwDEoppUvz8/PyvVRm7I/rup1O5zSKMOwRU8GMi9jWyuVytVq1rGWxdbbbez+D4Nfw8vNR/dQVHr832aOBA0EYOo4jCiyKItfzwvA3B8SHJNquoqSdjDuN82hlvhRjMPHvVD0tR0jaJMZ0c282GA5A4ZzgdBDNZD7z9PTcIwDH/reZrKaqtH+Xi+wCqdXnSmDknZhpI/gLxP9/myh6ppgAAAAASUVORK5CYII="></button><button
              type="button" data-view="image" aria-pressed="false" aria-label="Ask by Image" class="shrink-0 hover:brightness-125"><img
                alt="" class="w-7 sm:w-[36px]"
                src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACcAAAAmCAIAAADInRXHAAAECUlEQVR4nL1XsXLbRhB9C6tGeotw2oQc1wHYJ5RrDTluE4pprUM+gMyk9YCjWmbqCGR6MXVGyKTNgGptgXLK2EhaYVMceDgeDpRkOdnBcA7L3X27e7t7B9pvPcH/To5aMbN1/WHWAEc3QtucveoPolKcSIkzs+Lf05FCf2EAKCoIizgzA/IBkVpTw1OZ5hu1FkJcr6+Gw6HVoz3jnZkdona77bquYhJRPeeSeXl5+de7d47jqKwQwMzd4AsA3SCYzWZbWgBvZRgAcHBwEEUvFaSeYSslSdIfPFc+0cYh+eq6Ltm2Zk+XFkKE4bERkJEJg1PtOrND5Pt+EARA4XkegFbrsRACKJLffk+SBBsP6PG+R0QEeJ53cfErgDzP4zherVY1Fy1FsFwu3+e5cmq9vrJlBHmetztPq1iVs0IIufiq92y9XhuR1aPUOI6sWCJKkiQIgjrq+fm5nmpSU2KV/uG67vn5L6PRqLRrdbuZaKNFwHx+5vt+kiSDwXOGw3xT1ZpMmqwFWUGr1apqGy0sK4zkG+OFZLOVTLkpVafKhXNrlRoCWxNHuq+PkU2P5XkOIMsyQ6Vghr6vTXhBEHS73cX87Cq7lhiyU5U3Vr8n3/+Qpul8/jPXGgF6hg0i4JHjHPS+XMzPQvHi4uKi3W7r4RpJ0w3KKKfTE1mVdQgHttFDG1Hf95Var9ezmsD2XFSkF4cRrmM4biis12+xyWGaplYTruuOx+Oj4dcAjKHftH079xWYzWae5/m+v1gslstlfSNd113M5+32ZwDanadhGGp96TAXAFqtVpZlMqNS0Zz+0NpO/o4nE2KHiBw8YhT6dnziunEcS0gAg/7hOnsTTU8AMBNRIZlRFMlxveukK/tV3zyHC9wwFSpQZiZgMpl0Op/rumEYht8dozwhIQMFYAwsC2oZcUOPlmpEURT1+4d1xfBYhOKFVUuRJcN1+HqFj8djK2QJHIYAptOTJtjGWLG5KpguMwshhmXFNlIYhoaMPj4bY5VnnxAiy7JoOlVMEYbGGdxEk8kkz/+pDGrj044qIeP4J1kLnueJMASzgrx1ekuKopdpmtaF7ag6JDP3+4cF8995fnT0je74XajT6aC2TXXU4om3LyGljxJg0D+8O5IkPURzIhqiruuenp7KKHXR+0LWPdAX5V2CiLKr1w+xeyu1vE/V2jF8qXv3cLIMmSZRNegfjlqfMxWqOoHr2A8ndUqaqHG8+CgAVlK3axl0hTqbzerhfpQMZ1k2VdNN3hGV9fd5Pjz6Nlu/1RUekmF1WRyNRll2DS2Gra/mNE0Hg0Ecx3rQHxzu9fWfr1792Os9S9NLbIZw2a/yO6fu5o5b5x1JqVm+6axGmybZvWhHinadr/8d/Qs9EDh2jUkj7wAAAABJRU5ErkJggg=="></button><button
              aria-label="Submit" class="shrink-0 hover:brightness-125"><img alt="" class="w-7 sm:w-[36px]"
                src="data:image/png;base64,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"></button>
          </form>
        </section>
      </div>
      <p id="status" role="status" hidden
        class="fixed bottom-4 right-4 z-50 rounded-xl border border-[#414141] bg-[#1b1c1e] px-4 py-3 text-sm shadow-xl">
      </p>
    </main>
  </div>

  <dialog id="pro-dialog" aria-labelledby="pro-title"
    class="m-auto max-w-none overflow-y-auto rounded-[30px] border-2 border-[#008cff] bg-black p-0 text-white shadow-[0_0_38px_#008cff50] backdrop:bg-black/80 backdrop:backdrop-blur-sm">
    <div class="relative px-5 pb-8 pt-12 sm:px-10 sm:pt-14 lg:px-[9.7%]">
      @foreach (['left-0', 'right-0 -scale-x-100'] as $circuitSide)
        <div aria-hidden="true" class="pro-circuit {{ $circuitSide }} hidden sm:block">
          @foreach ([23, 38, 49, 31, 57, 72, 86, 62, 45, 70, 52, 32, 58, 44, 25] as $track => $length)
            <span style="--track: {{ 7 + $track * 6 }}%; --length: {{ $length }}%"></span>
          @endforeach
        </div>
      @endforeach
      <form method="dialog">
        <button aria-label="Close Pro Access" autofocus class="absolute right-4 top-4 z-10 grid size-10 place-items-center rounded-full bg-[#171717] text-2xl hover:bg-neutral-700">×</button>
      </form>
      <div class="relative">
        <h2 id="pro-title" class="text-center text-3xl font-extrabold tracking-wide sm:text-5xl lg:text-[clamp(3rem,4.4vw,4.5rem)] lg:leading-tight">GET <span class="text-[#ff9500]">PRO</span> ACCESS</h2>

        <ul class="mx-auto mt-8 grid max-w-[890px] gap-x-12 gap-y-5 sm:grid-cols-2 lg:mt-11">
          <li class="flex items-center gap-3">
            <span aria-hidden="true" class="grid size-10 shrink-0 place-items-center rounded-full border-2 border-dashed text-xs font-bold">24/7</span>
            <div><p class="text-lg leading-tight sm:text-2xl">24/7 Availability</p><p class="text-neutral-400 sm:text-lg">Get assistance at any time</p></div>
          </li>
          <li class="flex items-center gap-3">
            <span aria-hidden="true" class="w-10 shrink-0 text-center text-5xl leading-none text-neutral-400">∞</span>
            <div><p class="text-lg leading-tight sm:text-2xl">No Limits</p><p class="text-neutral-400 sm:text-lg">Engage in boundless conversations</p></div>
          </li>
          <li class="flex items-center gap-3">
            <span aria-hidden="true" class="grid size-10 shrink-0 place-items-center rounded-full border-4 border-neutral-400 text-2xl text-neutral-400">✓</span>
            <div><p class="text-lg leading-tight sm:text-2xl">Higher Word Limit</p><p class="text-neutral-400 sm:text-lg">Extend your messages</p></div>
          </li>
          <li class="flex items-center gap-3">
            <span aria-hidden="true" class="w-10 shrink-0 text-center text-5xl leading-none text-neutral-400">⊘</span>
            <div><p class="text-lg leading-tight sm:text-2xl">No Ads</p><p class="text-neutral-400 sm:text-lg">Interruption-free experience</p></div>
          </li>
        </ul>

        <fieldset class="mt-8 grid gap-4 sm:grid-cols-3 lg:mt-11 lg:gap-5">
          <legend class="sr-only">Subscription plan</legend>
          @foreach ([
            ['id' => 'weekly', 'title' => 'Weekly', 'detail' => 'Basic', 'price' => '$4.99', 'period' => '$4.99/weekly'],
            ['id' => 'monthly', 'title' => 'Monthly', 'detail' => 'Popular', 'price' => '$14.99', 'period' => '$14.99/monthly'],
            ['id' => 'yearly', 'title' => 'Yearly', 'detail' => 'Best Value', 'price' => '$149.99', 'period' => '$149.99/yearly'],
          ] as $plan)
            <label class="block cursor-pointer">
              <input type="radio" name="pro-plan" value="{{ $plan['id'] }}" class="peer sr-only" {{ $plan['id'] === 'monthly' ? 'checked' : '' }}>
              <span class="block h-full overflow-hidden rounded-[28px] border-2 border-[#171717] bg-[#0f0f0f] text-center peer-checked:border-[#008cff] peer-checked:[&>span:first-child]:bg-[#0088ed] peer-focus-visible:ring-2 peer-focus-visible:ring-white">
                <span class="block bg-[#171717] px-2 py-2 text-xl sm:text-2xl">{{ $plan['title'] }}</span>
                <span class="block px-2 py-3 sm:min-h-[164px]">
                  <span class="block text-yellow-400">{{ $plan['detail'] }}</span>
                  <span class="mt-1 block text-3xl font-bold sm:text-4xl">{{ $plan['price'] }}</span>
                  <span class="mt-1 block text-xs text-neutral-400">{{ $plan['period'] }}</span>
                  @if ($plan['id'] === 'monthly')
                    <span class="mt-3 inline-block rounded-full bg-[#0088ed] px-4 py-1 text-sm">3 Days Free Trial</span>
                  @endif
                </span>
              </span>
            </label>
          @endforeach
        </fieldset>

        <fieldset class="mt-7">
          <legend class="mb-3 text-center text-sm font-semibold tracking-wide text-neutral-400 uppercase sm:text-base">Payment Method</legend>
          <div class="mx-auto grid max-w-[620px] grid-cols-1 gap-3 sm:grid-cols-2">
            <label class="block cursor-pointer">
              <input type="radio" name="payment-provider" value="stripe" class="peer sr-only" checked>
              <span class="flex h-full items-center justify-center gap-3 rounded-2xl border-2 border-[#171717] bg-[#0f0f0f] px-5 py-3.5 text-center transition-all peer-checked:border-[#008cff] peer-checked:bg-[#0c2438] peer-focus-visible:ring-2 peer-focus-visible:ring-white">
                <svg class="size-6 shrink-0 text-[#008cff]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <rect x="2" y="5" width="20" height="14" rx="2" />
                  <line x1="2" y1="10" x2="22" y2="10" />
                </svg>
                <span class="text-base font-semibold sm:text-lg">Credit / Debit Card</span>
              </span>
            </label>
            <label class="block cursor-pointer">
              <input type="radio" name="payment-provider" value="paypal" class="peer sr-only">
              <span class="flex h-full items-center justify-center gap-3 rounded-2xl border-2 border-[#171717] bg-[#0f0f0f] px-5 py-3.5 text-center transition-all peer-checked:border-[#008cff] peer-checked:bg-[#0c2438] peer-focus-visible:ring-2 peer-focus-visible:ring-white">
                <svg class="size-6 shrink-0 text-[#0079c1]" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M7.076 21.337H2.47a.641.641 0 0 1-.633-.74L4.944 3.72a.786.786 0 0 1 .776-.653h7.16c3.27 0 5.485 1.583 5.093 4.887-.333 2.769-2.188 4.316-4.946 4.316H9.72l-1.34 7.643a.64.64 0 0 1-.632.532z"/>
                  <path d="M18.847 8.077c-.33 2.769-2.185 4.316-4.943 4.316H10.6l-1.34 7.643a.64.64 0 0 1-.633.532H5.666a.48.48 0 0 1-.475-.555l.89-5.068.324-1.85a.786.786 0 0 1 .776-.653h2.383c2.757 0 4.613-1.547 4.945-4.316.392-3.304-1.823-4.887-5.093-4.887H3.456a.786.786 0 0 0-.776.653L.044 19.98a.641.641 0 0 0 .633.74h4.606l1.34-7.643h2.646c3.27 0 5.485-1.583 5.093-4.887 0-.038-.005-.075-.008-.113h4.493z" opacity=".2"/>
                </svg>
                <span class="text-base font-semibold sm:text-lg">PayPal</span>
              </span>
            </label>
          </div>
        </fieldset>

        <div class="mt-5 mx-auto max-w-[620px] grid gap-3 sm:grid-cols-2">
          <div>
            <label for="modal-customer-name" class="block text-xs font-medium text-neutral-400 mb-1">Your Name</label>
            <input type="text" id="modal-customer-name" placeholder="Hammad Raza" value="{{ $authName }}"
              class="w-full rounded-xl border border-white/15 bg-[#0f0f0f] px-3.5 py-2.5 text-sm text-white placeholder:text-neutral-500 focus:border-[#008cff] focus:outline-none">
          </div>
          <div>
            <label for="modal-customer-email" class="block text-xs font-medium text-neutral-400 mb-1">Email for Receipt</label>
            <input type="email" id="modal-customer-email" placeholder="you@example.com" value="{{ $authEmail }}"
              class="w-full rounded-xl border border-white/15 bg-[#0f0f0f] px-3.5 py-2.5 text-sm text-white placeholder:text-neutral-500 focus:border-[#008cff] focus:outline-none">
          </div>
        </div>

        <div class="mt-7 text-center">
          <button type="button" id="pro-continue" class="min-h-[58px] w-full max-w-[317px] rounded-xl bg-[#0079d5] px-5 text-xl hover:bg-[#0070c5] sm:text-2xl">Try for Free</button>
          <p class="mt-3 text-xs text-neutral-300">No commitment. Cancel anytime.</p>
          <div class="mt-3">
            <a href="{{ route('payment.checkout') }}" class="text-xs text-[#008cff] hover:underline font-medium">Or open dedicated checkout page &rarr;</a>
          </div>
          <p id="pro-status" role="status" class="mt-2 text-sm text-neutral-300"></p>
        </div>
        <div class="mt-6 flex flex-wrap items-center justify-center gap-x-8 gap-y-3 text-sm text-neutral-300">
          <button type="button" data-pro-info="Privacy policy" class="underline hover:text-white">Privacy Policy</button>
          <span aria-hidden="true">|</span>
          <button type="button" data-pro-info="Terms and conditions" class="underline hover:text-white">Terms &amp; Conditions</button>
          <span aria-hidden="true">|</span>
          <button type="button" data-pro-info="Purchase restoration" class="underline hover:text-white">Restore Purchase</button>
        </div>
      </div>
    </div>
  </dialog>

  <dialog id="image-picker" aria-label="Upload Photo" class="m-auto bg-transparent p-0 text-neutral-200 backdrop:bg-black/70 backdrop:backdrop-blur-sm">
    <button id="image-browse" type="button" class="grid size-[min(82vw,370px)] place-content-center gap-4 rounded-[32px] border-2 border-dashed border-neutral-600 bg-[#252628] text-[34px] hover:border-[#008cff]">
      <span aria-hidden="true" class="text-6xl">⇧</span>
      Upload Photo
    </button>
    <form method="dialog" class="mt-3 text-center"><button class="rounded-lg px-3 py-2 hover:bg-white/10">Cancel</button></form>
    <input id="image-file" type="file" accept="image/jpeg,image/png,image/webp" hidden>
  </dialog>
  <script>
  const get = id => document.getElementById(id)
  const storageKey = 'chatbot-studio-v1'
  let chats = [{ title: 'Chat 1', messages: [] }]
  let active = 0
  let showHistory = true

  try {
    localStorage.removeItem(storageKey)
  } catch {
    // Ignore when browser storage is unavailable.
  }

  function element(tag, classes, label) {
    const node = document.createElement(tag)
    node.className = classes
    if (label !== undefined) node.textContent = label
    return node
  }

  function button(label, classes, action) {
    const node = element('button', classes, label)
    node.type = 'button'
    node.addEventListener('click', action)
    return node
  }

  async function copy(text) {
    try {
      await navigator.clipboard.writeText(text)
      notify('Copied to clipboard.')
    } catch {
      window.prompt('Copy this text', text)
    }
  }

  let statusTimer
  function notify(text) {
    const status = get('status')
    status.textContent = text
    status.hidden = false
    clearTimeout(statusTimer)
    statusTimer = setTimeout(() => { status.hidden = true }, 3500)
  }
  document.querySelectorAll('[data-demo]').forEach(control => {
    control.onclick = () => notify(control.dataset.demo + ' is unavailable in this demo.')
  })

  const proDialog = get('pro-dialog')
  const proStatus = get('pro-status')
  const proContinue = get('pro-continue')

  document.querySelectorAll('[data-open-pro]').forEach(control => {
    control.addEventListener('click', () => {
      const modelName = control.dataset.proModel
      proStatus.textContent = modelName ? `🔒 Upgrade to Pro to unlock ${modelName}` : ''
      proDialog.showModal()
    })
  })

  proDialog.addEventListener('change', event => {
    if (event.target.name === 'pro-plan') {
      proContinue.textContent = event.target.value === 'monthly' ? 'Try for Free' : 'Continue'
      proStatus.textContent = ''
    } else if (event.target.name === 'payment-provider') {
      proStatus.textContent = ''
    }
  })

  proContinue.addEventListener('click', async () => {
    const plan = proDialog.querySelector('input[name="pro-plan"]:checked')?.value
    const provider = proDialog.querySelector('input[name="payment-provider"]:checked')?.value
    const customer_name = proDialog.querySelector('#modal-customer-name')?.value || ''
    const customer_email = proDialog.querySelector('#modal-customer-email')?.value || ''
    if (!plan || !provider) {
      proStatus.textContent = 'Choose a plan and payment method.'
      return
    }

    proContinue.disabled = true
    proStatus.textContent = 'Opening secure checkout…'

    const checkoutFallback = `/checkout?plan=${encodeURIComponent(plan)}&method=${provider === 'paypal' ? 'paypal' : 'card'}&email=${encodeURIComponent(customer_email)}&name=${encodeURIComponent(customer_name)}`

    try {
      const response = await fetch('/subscription-orders', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
        },
        body: JSON.stringify({ plan, provider, payment_method: provider === 'stripe' ? 'card' : 'paypal', customer_name, customer_email })
      })
      const result = await response.json()
      if (response.ok && result.checkout_url) {
        location.assign(result.checkout_url)
        return
      }
      location.assign(checkoutFallback)
    } catch {
      location.assign(checkoutFallback)
    }
  })

  proDialog.querySelectorAll('[data-pro-info]').forEach(control => {
    control.addEventListener('click', () => {
      proStatus.textContent = control.dataset.proInfo + ' is unavailable in this preview.'
    })
  })

  let viewMode = 'chat'
  const voiceChat = { messages: [] }
  const imageChat = { messages: [] }
  const suggestionChat = { messages: [] }
  const currentChat = () => viewMode === 'suggestion-chat' ? suggestionChat : viewMode === 'image' ? imageChat : viewMode === 'voice' ? voiceChat : chats[active]

  function render() {
    updateComposer()
    const messages = get('messages')
    messages.replaceChildren()
    const current = currentChat()
    if (viewMode === 'chat' && !current?.messages.length) {
      messages.append(element('p', 'm-auto text-sm text-slate-400', 'Send a message to start the conversation.'))
    }
    for (const message of current?.messages ?? []) {
      const isUser = message.role === 'user'
      const bubble = element('article', isUser
        ? 'min-w-[120px] max-w-[85%] self-end rounded-[15px] rounded-br-none bg-[#1b1c1e] px-[18px] py-[16px] text-[18px] sm:min-w-[171px]'
        : 'relative ml-[38px] w-[calc(100%-38px)] max-w-[773px] self-start rounded-[13px] border-2 border-[#242424] bg-black px-[18px] py-[14px] text-[19px] before:absolute before:-left-[40px] before:-top-[2px] before:size-8 before:rounded-[8px] before:bg-[#0b3558] before:content-[""]')
      bubble.setAttribute('aria-label', isUser ? 'You' : 'Assistant')
      if (message.image) {
        const preview = element('img', 'mb-3 ml-auto size-36 border border-neutral-500 object-contain sm:size-[205px]')
        preview.src = message.image
        preview.alt = 'Uploaded photo'
        bubble.append(preview)
      }
      bubble.append(element('p', 'whitespace-pre-wrap break-words leading-relaxed', message.text))
      if (!isUser) {
        const actions = element('div', 'mt-9 flex gap-4 pb-1')
        const copyButton = button('', 'hover:brightness-125', () => copy(message.text))
        copyButton.innerHTML = '<img alt="" class="size-7" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABwAAAAbCAIAAADganh7AAAB90lEQVR4nNVVsZrTMAyW+rF4xOkEKRPOBgdjN+4YW7aulAnat6GMnfsK0LGw3d1WYKvZcLekGzZTxOCc49ghzXqaLEv6/UuWZYB7L4gYr/3NrthuM+f83du5EMJHJCJEJCK7mef59e3Ndrt1UQ+6QZfLZfrosTHGGBPDWZ/hcPhmMpVSSil7gUoptdar1arDZzabvb68yrJMSmmPDEGTJPHV3W5nNy1HrbWlbMVCaK19tcE0ecjn83mWZS5NH93t7Pf7zWZj/hoCqOpAQERQklUboNPpVAihtVZKNcgP6iImSXLx8sXvo3LXgoiEYVfUoJxzRPz4aaWUcokEcvHs+WKxeJKO/Axit0GQo7vl2BUAjDGIyBhrtbaAImLQ8K09T0T/O9JJnX7g6quB6ey7CtPv9u6DGIL2ielzcKOmAFCW5dmYs7g1aPCifWmdWP1Aox6OqVGbHa1xUNvq2+9DAe/yZoxdvbq06/F4DACnvGgBhZLgXL0IqyEwGo0mk4nlQURKqevbmzbQ3nwB4HA4rNdrxhgiFkVx+CXv4gHIBx3U78fn66tItfr954/YGajJ9JQX8FQs3n8wxrhOCFqCcw4Ax+MRq/CWx9YY0p+3X4QQaZq6SsULAMhPxe7b16Dw7viKRFCs6o+jqnsQ0V6gxf1joml7v+Uf8JEa8gwu+FUAAAAASUVORK5CYII=">'
        copyButton.setAttribute('aria-label', 'Copy reply')
        const share = button('', 'hover:brightness-125', async () => {
          if (!navigator.share) return copy(message.text)
          try { await navigator.share({ text: message.text }) }
          catch (error) { if (error.name !== 'AbortError') await copy(message.text) }
        })
        share.innerHTML = '<img alt="" class="size-7" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABsAAAAbCAIAAAACtmMCAAACwUlEQVR4nM2Uv3MSQRTH30YL7qjYtdKjkrtUQjouVhA7D7uQSsifYOKPGXRMnPFXrNRKnZRoFVJyZyWky3UKdgcdR2yyl8pbG30WmyFwkIE440y+3e28+7zve/veApwXkf8KJyP4s+XSLl8pFou6rodh2G63bdvmR0E0wey4S5RVKhVVVYUQiqIAQBAEL7ZeCiGGw+ZmJ5ZKpXg8Xnfsew/ubzzZ9H2fUrqUy0fCzkA0DAMAHMcBAM65bduEkGQy+Y/EhXQGEQFA1gsAqqoCgDwc1sWpLEVRyuXyQjoj/7+7tr6zW1NjimVZAND63pZhhBBJH714QiillNJ+zw9/CQDIXEvL9h0GvFarrSwXKaVyXBBxb29vZ7cWcXBCpJSulsq6rstsdcdOJpPSWqPRsD87QghENE0znU4LIVzX7XQ6A2tRImNs/c4aYywMQ/+gr19NyfMgCKrVqtftTG3OQMd9TKVSjLGvrW/b29sywfOnzxDx5autMAyH2zJ+FREd37VhGIjYarXkJ+e81+sBQCwWG46OFkgmLMgx0fd9Qsi8bshPSiljDAAi+xDRRL8nfXxUeagoiuu6hwG/bi5Koud51Wp1fHkngManxzTNleXioEyv22GMsQQVQtQdu9lsynMjpWuahojtdjs4CsZNjjSCMWYYRiKR6Ha7nucpinLLKuRyOUKINFsoFLLZLABcIOQ3Yt2x5VKeSpwoXddXS2XGGCISQn6K0HXduKKapgkAr9++6XRGZmum12zY7OPNDR5wQCjctCzL2t/fr376OBw8+aWIjIUQorZbI4QgAc65PPQ8DxEHSzmFOD4WCOB5HvxB0zQBAQAymQwhpP/jIBI8/e0Z6EuzYRhG+XZpMWuqqqppmhCi0WhE65udCAA38kv5fJ5SCnPkiAfvPrzv9/uTQyfu02ma1w1N085k5ZzpL3I3NcOEEWaLAAAAAElFTkSuQmCC">'
        share.setAttribute('aria-label', 'Share reply')
        actions.append(share, copyButton)
        bubble.append(actions)
      }
      messages.append(bubble)
    }
    messages.scrollTop = messages.scrollHeight

    const list = get('chat-list')
    list.replaceChildren()
    chats.forEach((chat, index) => {
      const row = element('li', 'relative flex min-h-[68px] items-center rounded-[22px] bg-[#0f0f0f]')
      const select = button(chat.title, 'flex min-w-0 flex-1 items-center gap-2 rounded-[22px] px-5 py-3 text-left text-[24px] text-[#d1d1d1] hover:bg-white/5', () => {
        active = index
        render()
      })
      select.innerHTML = '<img alt="" class="w-[30px] shrink-0" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAB8AAAAeCAIAAABbkFLLAAACRUlEQVR4nK1W3dWqMBDc9fhowAYMFsBHA4QCPOA7YgFIJXZgB3agFABYAQ0gNiAUQO5DvMhv4P7MU0iWyWQ2uydICIE/ASJyzmcGL8cWOOeIyBhzHIcxRildr9cA8H6/0zRN0/R2uyVJMkFPCCGEKIpC2vB9P8syLkWWZb7vN39XFGW1WtUk2HdG07TL5WJZ1szjZ1nmOE6e5/2lRfMDEW3bjuO4Q900WoybM9vt9vF42LYtGFqRTTdc15VbIYfrujWV8OfrDKU0SRKRur8A57wsS9M0WxbVu03mcA6iKGqa8fHd8zxN0yS6Bsd9WJbleV5Xe194VVWTSkVMJzLLspZ2xlhfeDP7YxAxnUhN0xhjYrxERMdx4Hdx1kHX67VzheuAZjOglB6Px86u+/1elDESQsIwrHersdlsiqKYlK+q6uv16kymaWqaJiIuAeDn56f/W5Ikg+XXAaV0bJJzjoSQsiwnWWp0DBxbUhQFABbyG9b5WR7Q33WJiEVRqKoqF1sURZqm/VVK6aA5H3YAeD6fhmFIqAHA87w4jqHnzGBWW+xJkoyxCyLO+fl8vt/vg9rHqAEACCG73a5Tn3MKVY5vrYrL1zzynEKdg08XO5/P/4uxhbrjRFE06ElVVYOTcgNbHRgAgiAoiqJ/AkQcnIQZBn7Z8zw/nU7/5IOEHQDCMDwcDnOa10wMvDgopWEYdi6yaAPzM08IQcRFfyHPc13XgyBo9shB92WqRWLk70jLsmzbNgxD1/X5zwWhb4KdjzfbmfgFMZhw1CytEOEAAAAASUVORK5CYII=">'
      select.append(element('span', 'truncate', chat.title))
      if (index === active) select.setAttribute('aria-current', 'true')

      const details = element('details', 'group')
      const summary = element('summary', 'cursor-pointer list-none rounded-lg px-4 py-2 text-[28px] leading-none hover:bg-white/10', '⋮')
      summary.setAttribute('aria-label', 'Options for ' + chat.title)
      const menu = element('div', 'absolute right-6 top-[52px] z-10 w-[168px] rounded-[20px] rounded-tr-none border border-[#414141] bg-[#1b1c1e] p-1 shadow-xl')
      const option = 'block w-full rounded-lg px-3 py-[14px] text-left text-sm hover:bg-white/10'
      menu.append(
        button('Copy', option, () => {
          details.open = false
          copy(chat.messages.map(({ role, text }) => role + ': ' + text).join('\n') || chat.title)
        }),
        button('Delete', option, () => {
          chats.splice(index, 1)
          if (index < active) active -= 1
          active = Math.max(0, Math.min(active, chats.length - 1))
          render()
        }),
        button('Rename', option, () => {
          const title = window.prompt('Chat name', chat.title)?.trim()
          if (title) chat.title = title
          render()
        })
      )
      details.append(summary, menu)
      row.append(select, details)
      list.append(row)
    })
  }

  function addChat() {
    let number = 1
    while (chats.some(chat => chat.title === 'Chat ' + number)) number += 1
    chats.push({ title: 'Chat ' + number, messages: [] })
    active = chats.length - 1
  }

  function setView(view, trigger) {
    const chat = view === 'chat'
    const voice = view === 'voice'
    const image = view === 'image'
    const suggestionChatOpen = view === 'suggestion-chat'
    if (!voice && recognition) recognition.stop()
    viewMode = view
    get('chat').hidden = !chat && !voice && !image && !suggestionChatOpen
    get('image-form').hidden = !image
    get('chat-form').hidden = !chat
    get('voice-form').hidden = !voice
    get('tasks').hidden = view !== 'tasks'
    get('suggestions').hidden = view !== 'suggestions'
    get('suggestion-form').hidden = !suggestionChatOpen
    get('model-header').hidden = view === 'tasks' || view === 'suggestions'
    get('names').hidden = view !== 'names'
    get('history').hidden = !chat || !showHistory
    get('brand').hidden = view === 'names'
    get('name-brand').hidden = view !== 'names'
    get('history-toggle').setAttribute('aria-expanded', String(showHistory))
    get('workspace').classList.toggle('xl:grid-cols-[minmax(0,1fr)_minmax(245px,26.24%)]', chat && showHistory)
    get('heading').textContent = suggestionChatOpen || view === 'suggestions' ? 'Suggestions' : chat ? 'Ask AI with Text' : voice ? 'Ask with Voice' : image ? 'Ask by Image' : view === 'tasks' ? 'Task for AI' : 'AI Business Name Generator'
    document.querySelectorAll('[data-view]').forEach(button => button.setAttribute('aria-pressed', String(button === (trigger ?? document.querySelector('[data-view=' + (suggestionChatOpen ? 'suggestions' : view) + ']')))))
    render()
  }

  document.querySelectorAll('[data-view]').forEach(button => button.onclick = () => {
    setView(button.dataset.view, button)
    if (viewMode === 'image' && !selectedImage && !imageChat.messages.length) picker.showModal()
  })
  get('history-toggle').onclick = () => {
    showHistory = viewMode !== 'chat' || !showHistory
    setView('chat')
  }
  get('models').onclick = event => {
    if (event.target.tagName !== 'BUTTON') return
    // GPT-4 / GPT-4o buttons open the Pro upgrade dialog instead of switching model
    if (event.target.dataset.openPro !== undefined) return
    get('models').querySelectorAll('button').forEach(button => button.setAttribute('aria-pressed', String(button === event.target)))
  }
  get('new-chat').onclick = () => {
    addChat()
    render()
    get('message').focus()
  }
  get('clear').onclick = () => {
    if (!chats.length || !window.confirm('Clear all saved chats?')) return
    chats = []
    active = 0
    render()
  }
  const chatForm = get('chat-form')
  const sendButton = chatForm.querySelector('button:not([type="button"])')
  const pendingChats = new WeakSet()

  const voiceForm = get('voice-form')
  const transcript = get('transcript')
  const microphone = get('voice-mic')
  const voiceSend = get('voice-send')
  const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition
  let recognition = null

  function updateComposer() {
    if (!recognition && voiceChat.messages.length) transcript.placeholder = 'Ask anything'
    const pending = !!chats[active] && pendingChats.has(chats[active])
    sendButton.disabled = pending
    const suggestionPending = pendingChats.has(suggestionChat)
    suggestionForm.querySelector('button:not([type="button"])').disabled = suggestionPending
    suggestionForm.setAttribute('aria-busy', String(suggestionPending))
    chatForm.setAttribute('aria-busy', String(pending))
    const voicePending = pendingChats.has(voiceChat)
    const hasTranscript = !!transcript.value.trim()
    voiceForm.setAttribute('aria-busy', String(voicePending))
    voiceSend.hidden = !hasTranscript
    voiceSend.disabled = voicePending || !!recognition
    get('transcript-actions').hidden = !hasTranscript
    microphone.disabled = voicePending
  }

  const suggestionForm = get('suggestion-form')
  const suggestionInput = get('suggestion-message')
  suggestionForm.onsubmit = event => {
    event.preventDefault()
    sendMessage(suggestionInput, suggestionChat)
  }

  chatForm.onsubmit = event => {
    event.preventDefault()
    sendMessage(get('message'))
  }
  voiceForm.onsubmit = event => {
    event.preventDefault()
    if (!recognition) sendMessage(transcript, voiceChat)
  }

  async function sendMessage(input, conversation) {
    const text = input.value.trim()
    if (!text) return
    if (location.protocol === 'file:') {
      notify('Open this page through your Laravel server.')
      return
    }
    if (!conversation && !chats.length) addChat()
    const chat = conversation ?? chats[active]
    if (pendingChats.has(chat)) return

    const message = { role: 'user', text }

    chat.messages.push(message)
    pendingChats.add(chat)
    input.value = ''
    render()
    notify('Waiting for OpenRouter…')

    try {
      const response = await fetch('/chat', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ message: text })
      })
      const result = await response.json().catch(() => null)
      if (!response.ok) {
        const fallback = response.status === 419
          ? 'Your session expired. Reload the Laravel page and try again.'
          : 'The chat request failed (HTTP ' + response.status + ').'
        throw new Error(result?.error || result?.message || fallback)
      }
      if (typeof result?.text !== 'string' || !result.text.trim()) {
        throw new Error('The /chat route must return JSON with a non-empty text field.')
      }
      chat.messages.push({ role: 'assistant', text: result.text })
    } catch (error) {
      chat.messages.pop()
      if ((conversation || chats[active] === chat) && !input.value) input.value = text
      notify(error.message || 'Could not reach the local server.')
    } finally {
      pendingChats.delete(chat)
      render()
    }
  }

  transcript.addEventListener('input', updateComposer)
  get('voice-copy').onclick = () => copy(transcript.value.trim())
  get('voice-share').onclick = async () => {
    const text = transcript.value.trim()
    if (!navigator.share) return copy(text)
    try { await navigator.share({ text }) }
    catch (error) { if (error.name !== 'AbortError') await copy(text) }
  }
  microphone.onclick = () => {
    if (recognition) {
      recognition.stop()
      return
    }
    if (!SpeechRecognition || location.protocol === 'file:') {
      notify('Use speech recognition in a supported browser from the local server, or type your message here.')
      transcript.focus()
      return
    }

    const session = new SpeechRecognition()
    const draft = transcript.value.trim()
    session.lang = 'en-US'
    session.continuous = true
    session.interimResults = true
    recognition = session
    transcript.readOnly = true
    microphone.setAttribute('aria-pressed', 'true')
    microphone.setAttribute('aria-label', 'Stop microphone')
    transcript.placeholder = 'Listening…'
    get('voice-status').textContent = 'Listening.'
    updateComposer()

    function finish() {
      recognition = null
      transcript.readOnly = false
      microphone.setAttribute('aria-pressed', 'false')
      microphone.setAttribute('aria-label', 'Start microphone')
      transcript.placeholder = voiceChat.messages.length ? 'Ask anything' : 'Tap on mic and start speaking....'
      get('voice-status').textContent = 'Microphone stopped.'
      updateComposer()
    }

    session.onresult = event => {
      const speech = Array.from(event.results, result => result[0].transcript.trim()).join(' ')
      transcript.value = [draft, speech].filter(Boolean).join(' ')
      updateComposer()
    }
    session.onerror = event => {
      if (event.error === 'aborted') return
      notify(event.error === 'not-allowed'
        ? 'Allow microphone access in your browser to dictate, or type your message.'
        : 'Speech recognition stopped (' + event.error + '). You can type your message.')
    }
    session.onend = finish
    try { session.start() }
    catch {
      finish()
      notify('Could not start speech recognition. You can type your message.')
    }
  }

  const picker = get('image-picker')
  const fileInput = get('image-file')
  const imageForm = get('image-form')
  const imageQuestion = get('image-question')
  const imageStatus = get('image-status')
  const imageSend = get('image-send')
  let selectedImage = null
  let lastImage = null

  function setImage(file) {
    selectedImage = file
    get('image-attachment').hidden = !file
    if (get('image-preview').src.startsWith('blob:')) URL.revokeObjectURL(get('image-preview').src)
    if (file) get('image-preview').src = URL.createObjectURL(file)
    else get('image-preview').removeAttribute('src')
    imageQuestion.rows = file ? 4 : 1
    imageQuestion.placeholder = file ? 'Type task about uploaded picture' : 'Ask anything'
  }

  get('image-add').onclick = () => picker.showModal()
  get('image-browse').onclick = () => fileInput.click()
  get('image-remove').onclick = () => setImage(null)
  fileInput.onchange = () => {
    const file = fileInput.files[0]
    fileInput.value = ''
    if (!file) return
    if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 2 * 1024 * 1024) {
      notify('Choose a JPEG, PNG, or WebP image up to 2 MB.')
      return
    }
    setImage(file)
    picker.close()
    imageStatus.textContent = ''
    imageQuestion.focus()
  }

  imageForm.onsubmit = async event => {
    event.preventDefault()
    const text = imageQuestion.value.trim()
    const photo = selectedImage || lastImage
    if (!text || imageSend.disabled) return
    if (!photo) return picker.showModal()
    const data = new FormData()
    data.append('message', text)
    data.append('image', photo)
    const preview = selectedImage ? URL.createObjectURL(photo) : null
    imageSend.disabled = true
    imageForm.setAttribute('aria-busy', 'true')
    get('image-add').disabled = true
    get('image-remove').disabled = true
    imageQuestion.readOnly = true
    imageStatus.textContent = 'Analyzing photo…'
    try {
      const response = await fetch('/chat/image', {
        method: 'POST',
        headers: {
          Accept: 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: data
      })
      const result = await response.json().catch(() => null)
      if (!response.ok || typeof result?.text !== 'string' || !result.text.trim()) {
        throw new Error(result?.message || 'Image request failed (HTTP ' + response.status + ').')
      }
      imageChat.messages.push({ role: 'user', text, image: preview }, { role: 'assistant', text: result.text })
      lastImage = photo
      setImage(null)
      imageQuestion.value = ''
      imageStatus.textContent = ''
      render()
    } catch (error) {
      if (preview) URL.revokeObjectURL(preview)
      imageStatus.textContent = error.message
    } finally {
      imageSend.disabled = false
      imageForm.setAttribute('aria-busy', 'false')
      get('image-add').disabled = false
      get('image-remove').disabled = false
      imageQuestion.readOnly = false
    }
  }

  const categories = {
    'Educational Name': ['Academy', 'Learning Lab', 'Scholars'],
    'E-commerce Names': ['Market', 'Supply Co.', 'Goods'],
    'Automobile Names': ['Motors', 'Garage', 'Drive'],
    'Technology Names': ['Labs', 'Systems', 'Digital']
  }
  let selected = 'Educational Name'
  for (const category of Object.keys(categories)) {
    const item = button(category, 'min-h-[80px] rounded-[24px] border-[3px] border-[#242424] bg-black px-3 py-3 text-base hover:bg-[#171717] aria-pressed:border-[#008cff] lg:px-5 2xl:text-[28px]', () => {
      selected = category
      for (const peer of get('categories').children) peer.setAttribute('aria-pressed', String(peer === item))
      get('results').replaceChildren()
      get('description').focus()
    })
    item.setAttribute('aria-pressed', String(category === selected))
    get('categories').append(item)
  }
  get('name-form').onsubmit = event => {
    event.preventDefault()
    const description = get('description').value.trim()
    if (!description) return
    const words = description.split(/\s+/).slice(0, 2)
    const stem = words.map(word => word.charAt(0).toUpperCase() + word.slice(1)).join(' ')
    get('results').replaceChildren(...categories[selected].map(suffix =>
      element('li', 'break-words rounded-lg border border-white/10 bg-[#16191f] px-3 py-2', stem + ' ' + suffix)
    ))
  }
  get('message').addEventListener('keydown', event => {
    if (event.key === 'Enter' && !event.shiftKey && !event.isComposing) {
      event.preventDefault()
      chatForm.requestSubmit()
    }
  })

  transcript.addEventListener('keydown', event => {
    if (event.key === 'Enter' && !event.shiftKey && !event.isComposing) {
      event.preventDefault()
      voiceForm.requestSubmit()
    }
  })

  imageQuestion.addEventListener('keydown', event => {
    if (event.key === 'Enter' && !event.shiftKey && !event.isComposing) {
      event.preventDefault()
      imageForm.requestSubmit()
    }
  })

  const taskGroups = [
    ['🎓', 'Education', [
      ['📝', 'Rewriter', 'Rewrite any text in a fresh way.', 'Rewrite this text while preserving its meaning and tone:'],
      ['🧪', 'Science Teacher', 'Ask a science question.', 'Explain this science topic with a simple example:'],
      ['📚', 'English Teacher', 'Get help with English grammar and writing.', 'Explain the grammar and improve this English sentence:'],
      ['📐', 'Math Teacher', 'Understand a math problem step by step.', 'Solve this math problem and explain each step:']
    ]],
    ['💗', 'Social', [
      ['💬', 'Message Writer', 'Draft a message for any occasion.', 'Draft a friendly message for this occasion:'],
      ['📸', 'Caption Writer', 'Write a caption for a social post.', 'Write three short captions for this post:']
    ]],
    ['😄', 'Fun', [
      ['🎬', 'Story Writer', 'Turn an idea into a short story.', 'Write a short, playful story based on this idea:'],
      ['🧩', 'Quiz Maker', 'Make a quiz on a topic you choose.', 'Write five quiz questions with answers about:']
    ]],
    ['📣', 'Marketing', [
      ['✍️', 'Ad Copywriter', 'Write an ad for a product or service.', 'Write a short ad for this product and audience:'],
      ['🛍️', 'Business Name Ideas', 'Brainstorm names for a new business.', 'Suggest five business names for this description:']
    ]],
    ['🩹', 'Health', [
      ['🥗', 'Meal Ideas', 'Brainstorm meals based on your preferences.', 'Suggest simple meal ideas based on these preferences:'],
      ['📋', 'Appointment Questions', 'Prepare questions for a healthcare visit.', 'Help me organize questions to ask my healthcare professional about:']
    ]]
  ]

  function showTaskGroup(selected) {
    for (const [index, tab] of Array.from(get('task-categories').children).entries()) {
      tab.setAttribute('aria-pressed', String(index === selected))
    }
    const prompts = taskGroups[selected][2].map(([icon, title, description, draft]) => {
      const card = button('', 'flex min-h-[210px] flex-col items-start rounded-[30px] border border-transparent bg-black p-[29px] text-left hover:border-[#008cff] focus-visible:outline-[#008cff]', () => {
        addChat()
        chats[active].title = title
        setView('chat')
        const input = get('message')
        input.value = draft + ' '
        input.focus()
      })
      const symbol = element('span', 'mb-6 text-[44px] leading-none', icon)
      symbol.setAttribute('aria-hidden', 'true')
      card.append(symbol, element('span', 'text-[20px]', title),
        element('span', 'mt-0.5 text-lg text-neutral-400', description))
      return card
    })
    get('task-prompts').replaceChildren(...prompts)
  }

  taskGroups.forEach(([icon, name], index) => {
    const tab = button('', 'flex min-h-[64px] items-center gap-3 rounded-[24px] border-[3px] border-[#242424] bg-black px-5 text-lg hover:bg-[#171717] aria-pressed:border-[#008cff] xl:min-h-[84px] xl:text-[28px]', () => showTaskGroup(index))
    const symbol = element('span', 'text-[33px]', icon)
    symbol.setAttribute('aria-hidden', 'true')
    tab.append(symbol, element('span', '', name))
    get('task-categories').append(tab)
  })
  showTaskGroup(0)
  const suggestionColumns = [
    [
      ['Cooking', '🍳', ['What’s a quick and easy recipe for a nutritious breakfast?', 'Can you suggest some creative ways to use leftover ingredients in cooking?', 'What are some healthy alternatives to traditional cooking oils?']],
      ['Travel Tips', '🧳', ['What are some must-pack items for a solo backpacking trip?', 'Can you recommend budget-friendly travel destinations for a weekend getaway?', 'What’s your advice for navigating cultural differences while traveling?']],
      ['Fitness Goals', '🏋️', ['What are some effective bodyweight exercises for a home workout routine?', 'Can you recommend a beginner-friendly yoga routine for flexibility?', 'What’s your advice for staying motivated to achieve fitness goals?']],
      ['Having Fun', '🎉', ['What are some unique hobbies or activities to try for fun?', 'Can you suggest fun games or challenges for a group gathering?', 'What’s a creative DIY project idea for a rainy day indoors?']]
    ],
    [
      ['Technology', '💡', ['What emerging technology trends are worth keeping an eye on this year?', 'Can you recommend a productivity app to help with time management?', 'What’s your take on the future of artificial intelligence in everyday life?']],
      ['Coding', '💻', ['What are some beginner-friendly resources for learning programming?', 'Can you suggest a coding project idea for practicing problem-solving skills?', 'What’s your advice for overcoming coding challenges and staying motivated?']],
      ['Advice', '💬', ['What’s your best piece of advice for someone starting a new job?', 'Can you offer tips for effective communication in professional settings?', 'What’s your advice for maintaining a healthy work-life balance?']]
    ]
  ]
  const suggestionColors = ['bg-[#ff861c]', 'bg-[#008cff]', 'bg-[#c32687]']
  for (const groups of suggestionColumns) {
    const column = element('div', 'space-y-4')
    for (const [title, icon, prompts] of groups) {
      const group = element('section', 'space-y-2.5')
      group.append(element('h3', 'text-base font-medium tracking-wide', title))
      prompts.forEach((prompt, index) => {
        const row = button('', 'flex min-h-[62px] w-full items-center justify-between gap-4 rounded-[13px] border border-[#646b77] bg-[#1b1c1e] px-3.5 py-2 text-left text-sm hover:border-[#008cff] sm:pr-7', () => {
          setView('suggestion-chat')
          suggestionInput.value = prompt
          suggestionInput.focus()
        })
        const badge = element('span', 'grid size-[34px] shrink-0 place-items-center rounded-full ' + suggestionColors[index], icon)
        badge.setAttribute('aria-hidden', 'true')
        row.append(element('span', '', prompt), badge)
        group.append(row)
      })
      column.append(group)
    }
    get('suggestion-groups').append(column)
  }
  const emailPrompt = 'Write an email of acknowledgment.'
  get('suggestion-groups').children[1].append(button(emailPrompt, 'rounded-[13px] border border-[#646b77] bg-[#1b1c1e] px-4 py-3 text-left text-sm hover:border-[#008cff]', () => {
    setView('suggestion-chat')
    suggestionInput.value = emailPrompt
    suggestionInput.focus()
  }))
  get('task-links').append(button('Business Name Generator', 'rounded-[24px] border-2 border-[#242424] bg-black px-5 py-3 text-lg hover:border-[#008cff]', () => setView('names')))
  render()
</script>
</body>

</html>