<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Payment Successful - ChatBot Pro</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; color-scheme: dark; }
    .glow-success { box-shadow: 0 0 50px -10px rgba(16, 185, 129, 0.35); }
  </style>
</head>
<body class="min-h-screen bg-[#0a0a0c] text-neutral-100 flex flex-col justify-between">
  <!-- Header -->
  <header class="border-b border-white/10 bg-[#0f1012]/80 backdrop-blur-md">
    <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-3 sm:px-6">
      <a href="/" class="flex items-center gap-3">
        <span class="flex size-10 items-center justify-center rounded-xl bg-gradient-to-br from-[#008cff] to-[#0055bb] text-lg font-black text-white shadow-lg">AI</span>
        <div>
          <span class="text-lg font-bold tracking-tight text-white">ChatBot</span>
          <span class="ml-1.5 rounded-full bg-emerald-500/20 px-2 py-0.5 text-xs font-semibold text-emerald-400">PRO ACTIVE</span>
        </div>
      </a>
      <span class="text-xs text-neutral-400">Transaction ID: {{ Str::limit($order->gateway_reference, 16) }}</span>
    </div>
  </header>

  <!-- Main Success Receipt Content -->
  <main class="mx-auto max-w-2xl px-4 py-12 sm:px-6 flex-1 flex flex-col justify-center">
    <div class="rounded-3xl border border-white/10 bg-[#121316] p-6 sm:p-10 glow-success text-center">
      <!-- Animated Checkmark Icon -->
      <div class="mx-auto flex size-20 items-center justify-center rounded-full bg-emerald-500/20 text-emerald-400 ring-8 ring-emerald-500/10 mb-6">
        <svg class="size-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
        </svg>
      </div>

      <h1 class="text-3xl font-extrabold text-white tracking-tight sm:text-4xl">Payment Successful!</h1>
      <p class="mt-2 text-sm text-neutral-300 sm:text-base">
        Welcome to <strong class="text-white font-semibold">ChatBot Pro</strong>. Your subscription has been activated immediately.
      </p>

      <!-- Order Receipt Card -->
      <div class="mt-8 rounded-2xl border border-white/10 bg-[#17181c] p-6 text-left space-y-3.5 text-sm">
        <div class="flex justify-between items-center border-b border-white/10 pb-3">
          <span class="text-neutral-400">Order Reference</span>
          <span class="font-mono text-xs sm:text-sm font-semibold text-neutral-200">#{{ $order->id }} ({{ $order->gateway_reference }})</span>
        </div>

        <div class="flex justify-between items-center">
          <span class="text-neutral-400">Subscribed Plan</span>
          <span class="font-bold text-white">{{ $plan['name'] }} Plan</span>
        </div>

        <div class="flex justify-between items-center">
          <span class="text-neutral-400">Amount Charged</span>
          <span class="text-base font-extrabold text-emerald-400">${{ number_format($order->amount_cents / 100, 2) }} {{ $order->currency }}</span>
        </div>

        <div class="flex justify-between items-center">
          <span class="text-neutral-400">Payment Method</span>
          <span class="capitalize text-neutral-200 flex items-center gap-1.5 font-medium">
            @if ($order->payment_method === 'card')
              <svg class="size-4 text-[#008cff]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><rect x="2" y="5" width="20" height="14" rx="2" stroke-width="2"/><line x1="2" y1="10" x2="22" y2="10" stroke-width="2"/></svg>
              Credit / Debit Card
            @else
              <svg class="size-4 text-[#0079c1]" viewBox="0 0 24 24" fill="currentColor"><path d="M7.076 21.337H2.47a.641.641 0 0 1-.633-.74L4.944 3.72a.786.786 0 0 1 .776-.653h7.16c3.27 0 5.485 1.583 5.093 4.887-.333 2.769-2.188 4.316-4.946 4.316H9.72l-1.34 7.643a.64.64 0 0 1-.632.532z"/></svg>
              PayPal
            @endif
          </span>
        </div>

        @if (!empty($order->customer_name))
          <div class="flex justify-between items-center">
            <span class="text-neutral-400">Customer</span>
            <span class="text-neutral-200 font-medium">{{ $order->customer_name }}</span>
          </div>
        @endif

        @if (!empty($order->customer_email))
          <div class="flex justify-between items-center">
            <span class="text-neutral-400">Receipt Sent To</span>
            <div class="text-right">
              <span class="text-neutral-200 block font-medium">{{ $order->customer_email }}</span>
              <div class="flex items-center justify-end gap-2 mt-0.5">
                <span class="text-[11px] text-emerald-400 flex items-center gap-1">
                  <svg class="size-3 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                  Dispatched
                </span>
                <span class="text-neutral-600">|</span>
                <button type="button" id="btn-resend-receipt" class="text-xs text-[#008cff] hover:underline font-medium cursor-pointer">
                  Resend Receipt
                </button>
              </div>
              <span id="resend-status" class="block text-[11px] text-emerald-400 mt-0.5" hidden></span>
            </div>
          </div>
        @endif

        <div class="flex justify-between items-center border-t border-white/10 pt-3">
          <span class="text-neutral-400">Status</span>
          <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/10 px-2.5 py-0.5 text-xs font-semibold text-emerald-400">
            <span class="size-1.5 rounded-full bg-emerald-400"></span> Active Pro Member
          </span>
        </div>
      </div>

      <!-- Action Buttons -->
      <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center">
        <a href="/"
          class="flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#008cff] to-[#006bd1] py-3.5 px-6 font-bold text-white shadow-lg shadow-[#008cff]/20 hover:from-[#0098ff] hover:to-[#0078ea] transition">
          <span>Start Using ChatBot Pro</span>
          <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>
        <button type="button" onclick="window.print()"
          class="rounded-xl border border-white/15 bg-white/5 py-3.5 px-6 font-semibold text-neutral-300 hover:bg-white/10 hover:text-white transition">
          Print Receipt
        </button>
      </div>
    </div>
  </main>

  <footer class="border-t border-white/10 py-6 text-center text-xs text-neutral-500">
    &copy; {{ date('Y') }} ChatBot Inc. All rights reserved. 256-bit encrypted transactions.
  </footer>

  <script>
    const btnResend = document.getElementById('btn-resend-receipt')
    const resendStatus = document.getElementById('resend-status')
    btnResend?.addEventListener('click', async () => {
      btnResend.disabled = true
      btnResend.textContent = 'Sending email…'
      try {
        const res = await fetch("{{ route('payment.resend-receipt', $order) }}", {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
          }
        })
        const data = await res.json()
        if (!res.ok) throw new Error(data.message || 'Failed to send')
        resendStatus.textContent = data.message || 'Receipt email sent!'
        resendStatus.className = 'block text-[11px] text-emerald-400 mt-0.5'
        resendStatus.hidden = false
        btnResend.textContent = 'Resent!'
        setTimeout(() => {
          btnResend.disabled = false
          btnResend.textContent = 'Resend Receipt Email'
        }, 3000)
      } catch (err) {
        resendStatus.textContent = err.message || 'Could not resend email right now.'
        resendStatus.className = 'block text-[11px] text-rose-400 mt-0.5'
        resendStatus.hidden = false
        btnResend.disabled = false
        btnResend.textContent = 'Try Again'
      }
    })
  </script>
</body>
</html>
