<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Payment Cancelled - ChatBot Pro</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; color-scheme: dark; }
  </style>
</head>
<body class="min-h-screen bg-[#0a0a0c] text-neutral-100 flex flex-col justify-between">
  <header class="border-b border-white/10 bg-[#0f1012]/80 backdrop-blur-md">
    <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-3 sm:px-6">
      <a href="/" class="flex items-center gap-3">
        <span class="flex size-10 items-center justify-center rounded-xl bg-gradient-to-br from-[#008cff] to-[#0055bb] text-lg font-black text-white shadow-lg">AI</span>
        <span class="text-lg font-bold tracking-tight text-white">ChatBot</span>
      </a>
    </div>
  </header>

  <main class="mx-auto max-w-lg px-4 py-12 sm:px-6 flex-1 flex flex-col justify-center text-center">
    <div class="rounded-3xl border border-white/10 bg-[#121316] p-8 sm:p-10">
      <div class="mx-auto flex size-16 items-center justify-center rounded-full bg-amber-500/20 text-amber-400 mb-6">
        <svg class="size-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
        </svg>
      </div>

      <h1 class="text-2xl font-bold text-white sm:text-3xl">Payment Not Completed</h1>
      <p class="mt-2 text-sm text-neutral-400">
        Your payment attempt was cancelled and no funds were charged.
      </p>

      <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center">
        <a href="{{ route('payment.checkout', ['plan' => $plan]) }}"
          class="rounded-xl bg-[#008cff] py-3 px-6 font-bold text-white hover:bg-[#0070c5] transition">
          Try Again
        </a>
        <a href="/"
          class="rounded-xl border border-white/15 bg-white/5 py-3 px-6 font-semibold text-neutral-300 hover:bg-white/10 hover:text-white transition">
          Return to Free Chat
        </a>
      </div>
    </div>
  </main>

  <footer class="border-t border-white/10 py-6 text-center text-xs text-neutral-500">
    &copy; {{ date('Y') }} ChatBot Inc. All rights reserved.
  </footer>
</body>
</html>
