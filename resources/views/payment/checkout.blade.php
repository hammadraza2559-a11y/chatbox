<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Complete Your Subscription - ChatBot Pro</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    [hidden] { display: none !important; }
    body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; color-scheme: dark; }
    .pulse-glow { box-shadow: 0 0 35px -5px rgba(0, 140, 255, 0.35); }
  </style>
</head>
<body class="min-h-screen bg-[#0a0a0c] text-neutral-100 selection:bg-cyan-400 selection:text-black">
  <!-- Top Navigation Bar -->
  <header class="border-b border-white/10 bg-[#0f1012]/80 backdrop-blur-md sticky top-0 z-30">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3 sm:px-6">
      <a href="/" class="flex items-center gap-3 group">
        <span class="flex size-10 items-center justify-center rounded-xl bg-gradient-to-br from-[#008cff] to-[#0055bb] text-lg font-black text-white shadow-lg">AI</span>
        <div>
          <span class="text-lg font-bold tracking-tight text-white group-hover:text-[#008cff] transition">ChatBot</span>
          <span class="ml-1.5 rounded-full bg-[#008cff]/20 px-2 py-0.5 text-xs font-semibold text-[#008cff]">PRO</span>
        </div>
      </a>
      <div class="flex items-center gap-2 text-xs sm:text-sm text-neutral-400">
        <svg class="size-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
        </svg>
        <span>256-Bit SSL Encrypted Checkout</span>
      </div>
    </div>
  </header>

  <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-12">
    <div class="mb-8 text-center sm:text-left">
      <a href="/" class="inline-flex items-center gap-1.5 text-xs text-neutral-400 hover:text-white transition mb-3">
        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Back to ChatBot
      </a>
      <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl">Upgrade to <span class="text-[#008cff]">ChatBot Pro</span></h1>
      <p class="mt-1 text-sm text-neutral-400 sm:text-base">Unlock boundless intelligence, higher limits, GPT-4o capabilities, and zero interruptions.</p>
    </div>

    <form id="payment-form" method="POST" action="{{ route('payment.process') }}" class="grid gap-8 lg:grid-cols-12 lg:items-start">
      @csrf
      @if ($existingOrder)
        <input type="hidden" name="order_id" value="{{ $existingOrder->id }}">
      @endif

      <!-- Left Column: Plans & Payment Information -->
      <div class="space-y-6 lg:col-span-7">

        <!-- Plan Selection -->
        <section class="rounded-2xl border border-white/10 bg-[#121316] p-5 sm:p-6">
          <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-white flex items-center gap-2">
              <span class="flex size-6 items-center justify-center rounded-full bg-[#008cff] text-xs font-bold text-white">1</span>
              Choose Subscription Plan
            </h2>
            <span class="text-xs text-neutral-400">Cancel anytime</span>
          </div>

          <div class="grid gap-3 sm:grid-cols-3" id="plan-selector">
            @foreach ($plans as $planKey => $plan)
              <label class="relative block cursor-pointer group">
                <input type="radio" name="plan" value="{{ $planKey }}" class="peer sr-only"
                  data-price="{{ $plan['price'] }}"
                  data-cents="{{ $plan['amount_cents'] }}"
                  data-name="{{ $plan['name'] }}"
                  data-period="{{ $plan['period'] }}"
                  data-trial="{{ $plan['trial_days'] }}"
                  {{ $selectedPlan['id'] === $planKey ? 'checked' : '' }}>

                <div class="h-full rounded-xl border-2 border-white/10 bg-[#17181c] p-4 text-center transition-all peer-checked:border-[#008cff] peer-checked:bg-[#008cff]/10 peer-checked:shadow-lg peer-checked:shadow-[#008cff]/10 hover:border-white/20">
                  @if (!empty($plan['badge']))
                    <span class="absolute -top-2.5 left-1/2 -translate-x-1/2 rounded-full bg-[#008cff] px-2.5 py-0.5 text-[11px] font-bold text-white uppercase tracking-wider shadow">
                      {{ $plan['badge'] }}
                    </span>
                  @endif
                  <p class="text-sm font-semibold text-neutral-300">{{ $plan['name'] }}</p>
                  <p class="mt-2 text-2xl font-extrabold text-white">${{ number_format($plan['price'], 2) }}</p>
                  <p class="mt-0.5 text-xs text-neutral-400">{{ $plan['period'] }}</p>
                  @if ($plan['trial_days'] > 0)
                    <p class="mt-2 text-[11px] font-semibold text-cyan-300">{{ $plan['trial_days'] }} Days Free Trial</p>
                  @endif
                </div>
              </label>
            @endforeach
          </div>
        </section>

        <!-- Customer Contact Details -->
        <section class="rounded-2xl border border-white/10 bg-[#121316] p-5 sm:p-6">
          <h2 class="text-lg font-bold text-white flex items-center gap-2 mb-4">
            <span class="flex size-6 items-center justify-center rounded-full bg-[#008cff] text-xs font-bold text-white">2</span>
            Customer Details
          </h2>

          <div class="grid gap-4 sm:grid-cols-2">
            <div>
              <label for="customer_name" class="block text-xs font-medium text-neutral-300 mb-1.5">Full Name *</label>
              <input type="text" id="customer_name" name="customer_name" required autocomplete="name"
                value="{{ old('customer_name', request('name', session('customer_name', ''))) }}"
                placeholder="Jane Doe"
                class="w-full rounded-xl border border-white/15 bg-[#17181c] px-3.5 py-2.5 text-sm text-white placeholder:text-neutral-500 focus:border-[#008cff] focus:outline-none focus:ring-1 focus:ring-[#008cff] transition">
            </div>
            <div>
              <label for="customer_email" class="block text-xs font-medium text-neutral-300 mb-1.5">Email Address *</label>
              <input type="email" id="customer_email" name="customer_email" required autocomplete="email"
                value="{{ old('customer_email', request('email', '')) }}"
                placeholder="jane@example.com"
                class="w-full rounded-xl border border-white/15 bg-[#17181c] px-3.5 py-2.5 text-sm text-white placeholder:text-neutral-500 focus:border-[#008cff] focus:outline-none focus:ring-1 focus:ring-[#008cff] transition">
              <p class="mt-1 text-[11px] text-neutral-400">Order confirmation &amp; receipt will be sent here.</p>
            </div>
          </div>
        </section>

        <!-- Payment Method Selection -->
        <section class="rounded-2xl border border-white/10 bg-[#121316] p-5 sm:p-6">
          <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-white flex items-center gap-2">
              <span class="flex size-6 items-center justify-center rounded-full bg-[#008cff] text-xs font-bold text-white">3</span>
              Payment Method
            </h2>
            <div class="flex items-center gap-1.5 text-xs text-neutral-400">
              <span class="inline-block size-2 rounded-full bg-emerald-400"></span> Live Processing
            </div>
          </div>

          <!-- Method Tabs -->
          <div class="grid grid-cols-2 gap-3 mb-5">
            <label class="block cursor-pointer">
              <input type="radio" name="payment_method" value="card" class="peer sr-only" {{ $selectedMethod === 'card' ? 'checked' : '' }}>
              <div class="flex items-center justify-center gap-2 rounded-xl border-2 border-white/10 bg-[#17181c] py-3 px-4 text-center transition peer-checked:border-[#008cff] peer-checked:bg-[#008cff]/10 hover:border-white/20">
                <svg class="size-5 text-[#008cff]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <rect x="2" y="5" width="20" height="14" rx="2" />
                  <line x1="2" y1="10" x2="22" y2="10" />
                </svg>
                <span class="text-sm font-semibold text-white">Credit / Debit Card</span>
              </div>
            </label>

            <label class="block cursor-pointer">
              <input type="radio" name="payment_method" value="paypal" class="peer sr-only" {{ $selectedMethod === 'paypal' ? 'checked' : '' }}>
              <div class="flex items-center justify-center gap-2 rounded-xl border-2 border-white/10 bg-[#17181c] py-3 px-4 text-center transition peer-checked:border-[#008cff] peer-checked:bg-[#008cff]/10 hover:border-white/20">
                <svg class="size-5 text-[#0079c1]" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M7.076 21.337H2.47a.641.641 0 0 1-.633-.74L4.944 3.72a.786.786 0 0 1 .776-.653h7.16c3.27 0 5.485 1.583 5.093 4.887-.333 2.769-2.188 4.316-4.946 4.316H9.72l-1.34 7.643a.64.64 0 0 1-.632.532z"/>
                  <path d="M18.847 8.077c-.33 2.769-2.185 4.316-4.943 4.316H10.6l-1.34 7.643a.64.64 0 0 1-.633.532H5.666a.48.48 0 0 1-.475-.555l.89-5.068.324-1.85a.786.786 0 0 1 .776-.653h2.383c2.757 0 4.613-1.547 4.945-4.316.392-3.304-1.823-4.887-5.093-4.887H3.456a.786.786 0 0 0-.776.653L.044 19.98a.641.641 0 0 0 .633.74h4.606l1.34-7.643h2.646c3.27 0 5.485-1.583 5.093-4.887 0-.038-.005-.075-.008-.113h4.493z" opacity=".2"/>
                </svg>
                <span class="text-sm font-semibold text-white">PayPal</span>
              </div>
            </label>
          </div>

          <!-- Card Form View -->
          <div id="card-fields" class="space-y-4">
            <div class="flex items-center justify-between">
              <span class="text-xs text-neutral-400">Accepted: Visa, Mastercard, Amex, Discover</span>
              <button type="button" id="btn-fill-demo" class="text-xs font-semibold text-[#008cff] hover:underline">
                Use Test Card (4242...)
              </button>
            </div>

            <div>
              <label for="card_number" class="block text-xs font-medium text-neutral-300 mb-1.5">Card Number *</label>
              <div class="relative">
                <input type="text" id="card_number" name="card_number" inputmode="numeric" autocomplete="cc-number"
                  placeholder="4000 1234 5678 9010" maxlength="19"
                  class="w-full rounded-xl border border-white/15 bg-[#17181c] px-3.5 py-2.5 pr-12 text-sm font-mono text-white placeholder:text-neutral-500 focus:border-[#008cff] focus:outline-none focus:ring-1 focus:ring-[#008cff] transition">
                <span id="card-brand-badge" class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-neutral-400">
                  CARD
                </span>
              </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
              <div>
                <label for="card_expiry" class="block text-xs font-medium text-neutral-300 mb-1.5">Expiration Date *</label>
                <input type="text" id="card_expiry" name="card_expiry" inputmode="numeric" autocomplete="cc-exp"
                  placeholder="MM/YY" maxlength="5"
                  class="w-full rounded-xl border border-white/15 bg-[#17181c] px-3.5 py-2.5 text-sm font-mono text-white placeholder:text-neutral-500 focus:border-[#008cff] focus:outline-none focus:ring-1 focus:ring-[#008cff] transition">
              </div>
              <div>
                <label for="card_cvc" class="block text-xs font-medium text-neutral-300 mb-1.5">
                  CVV / CVC * <span class="text-neutral-500 font-normal">(3-4 digits)</span>
                </label>
                <input type="password" id="card_cvc" name="card_cvc" inputmode="numeric" autocomplete="cc-csc"
                  placeholder="•••" maxlength="4"
                  class="w-full rounded-xl border border-white/15 bg-[#17181c] px-3.5 py-2.5 text-sm font-mono text-white placeholder:text-neutral-500 focus:border-[#008cff] focus:outline-none focus:ring-1 focus:ring-[#008cff] transition">
              </div>
            </div>
          </div>

          <!-- PayPal View -->
          <div id="paypal-fields" hidden class="rounded-xl border border-white/10 bg-[#17181c] p-5 text-center">
            <div class="mx-auto mb-3 flex size-12 items-center justify-center rounded-full bg-[#0079c1]/15 text-[#0079c1]">
              <svg class="size-7" viewBox="0 0 24 24" fill="currentColor">
                <path d="M7.076 21.337H2.47a.641.641 0 0 1-.633-.74L4.944 3.72a.786.786 0 0 1 .776-.653h7.16c3.27 0 5.485 1.583 5.093 4.887-.333 2.769-2.188 4.316-4.946 4.316H9.72l-1.34 7.643a.64.64 0 0 1-.632.532z"/>
              </svg>
            </div>
            <p class="text-sm font-medium text-white">PayPal Instant Checkout</p>
            <p class="mt-1 text-xs text-neutral-400">Click below to authorize securely with your PayPal account or saved PayPal cards.</p>
          </div>
        </section>

      </div>

      <!-- Right Column: Order Summary -->
      <div class="lg:col-span-5">
        <aside class="sticky top-20 rounded-2xl border border-white/10 bg-[#121316] p-6 shadow-2xl">
          <h2 class="text-lg font-bold text-white border-b border-white/10 pb-4">Order Summary</h2>

          <!-- Selected Plan Info -->
          <div class="mt-4 flex items-start justify-between">
            <div>
              <p id="summary-plan-name" class="font-bold text-white text-base">{{ $selectedPlan['name'] }} Plan</p>
              <p id="summary-plan-period" class="text-xs text-neutral-400">{{ $selectedPlan['period'] }}</p>
            </div>
            <p id="summary-plan-price" class="text-lg font-extrabold text-white">${{ number_format($selectedPlan['price'], 2) }}</p>
          </div>

          <!-- Features Included -->
          <div class="mt-5 rounded-xl bg-[#17181c] p-4 text-xs text-neutral-300 space-y-2 border border-white/5">
            <p class="font-semibold text-white uppercase tracking-wider text-[10px] text-neutral-400">Included with Pro:</p>
            <div class="flex items-center gap-2">
              <svg class="size-4 text-cyan-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
              <span>Unlimited ChatGPT &amp; GPT-4o Messages</span>
            </div>
            <div class="flex items-center gap-2">
              <svg class="size-4 text-cyan-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
              <span>Vision &amp; Photo Analysis</span>
            </div>
            <div class="flex items-center gap-2">
              <svg class="size-4 text-cyan-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
              <span>High Speed Response &amp; Priority Queue</span>
            </div>
            <div class="flex items-center gap-2">
              <svg class="size-4 text-cyan-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
              <span>No Ads &amp; Early Feature Access</span>
            </div>
          </div>

          <!-- Price Calculation -->
          <div class="mt-5 space-y-2 border-t border-white/10 pt-4 text-sm">
            <div class="flex justify-between text-neutral-400">
              <span>Subscription Subtotal</span>
              <span id="summary-subtotal">${{ number_format($selectedPlan['price'], 2) }}</span>
            </div>
            <div id="trial-discount-row" class="flex justify-between text-emerald-400 {{ $selectedPlan['trial_days'] > 0 ? '' : 'hidden' }}">
              <span>3-Day Trial Discount</span>
              <span>-${{ number_format($selectedPlan['price'], 2) }}</span>
            </div>
            <div class="flex justify-between text-neutral-400">
              <span>Estimated Tax</span>
              <span>$0.00</span>
            </div>
            <div class="flex justify-between text-base font-bold text-white border-t border-white/10 pt-3">
              <span>Total Due Today</span>
              <span id="summary-total" class="text-xl text-[#008cff]">
                ${{ $selectedPlan['trial_days'] > 0 ? '0.00' : number_format($selectedPlan['price'], 2) }}
              </span>
            </div>
            <p id="summary-trial-note" class="text-[11px] text-neutral-400 text-right {{ $selectedPlan['trial_days'] > 0 ? '' : 'hidden' }}">
              Then ${{ number_format($selectedPlan['price'], 2) }}/month after 3 days. Cancel anytime.
            </p>
          </div>

          <!-- Checkout CTA -->
          <div class="mt-6">
            <button type="submit" id="submit-button"
              class="w-full rounded-xl bg-gradient-to-r from-[#008cff] to-[#006bd1] py-3.5 px-4 text-base font-bold text-white shadow-lg shadow-[#008cff]/20 hover:from-[#0098ff] hover:to-[#0078ea] focus:outline-none focus:ring-2 focus:ring-[#008cff] focus:ring-offset-2 focus:ring-offset-[#121316] transition active:scale-[0.99] disabled:opacity-60 disabled:cursor-not-allowed">
              <span id="submit-text">
                {{ $selectedPlan['trial_days'] > 0 ? 'Start 3-Day Free Trial' : 'Pay $' . number_format($selectedPlan['price'], 2) . ' & Upgrade' }}
              </span>
            </button>
            <p id="form-error" role="alert" class="mt-2 text-center text-xs text-rose-400" hidden></p>
          </div>

          <!-- Security Badges & Guarantees -->
          <div class="mt-6 pt-5 border-t border-white/10 text-center space-y-3">
            <div class="flex items-center justify-center gap-4 text-neutral-400 text-xs">
              <span class="flex items-center gap-1">
                <svg class="size-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                Encrypted
              </span>
              <span class="flex items-center gap-1">
                <svg class="size-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Instant Activation
              </span>
              <span class="flex items-center gap-1">
                <svg class="size-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                Cancel Anytime
              </span>
            </div>
            <p class="text-[11px] text-neutral-500">By confirming your subscription, you authorize recurring charges as outlined. You can cancel anytime with 1-click in account settings.</p>
          </div>
        </aside>
      </div>
    </form>
  </main>

  <!-- Interactive Script -->
  <script>
    const form = document.getElementById('payment-form')
    const submitBtn = document.getElementById('submit-button')
    const submitText = document.getElementById('submit-text')
    const formError = document.getElementById('form-error')

    const planRadios = document.querySelectorAll('input[name="plan"]')
    const methodRadios = document.querySelectorAll('input[name="payment_method"]')

    const cardFields = document.getElementById('card-fields')
    const paypalFields = document.getElementById('paypal-fields')
    const cardNumberInput = document.getElementById('card_number')
    const cardExpiryInput = document.getElementById('card_expiry')
    const cardCvcInput = document.getElementById('card_cvc')
    const cardBrandBadge = document.getElementById('card-brand-badge')
    const btnFillDemo = document.getElementById('btn-fill-demo')

    // Summary Elements
    const summaryPlanName = document.getElementById('summary-plan-name')
    const summaryPlanPeriod = document.getElementById('summary-plan-period')
    const summaryPlanPrice = document.getElementById('summary-plan-price')
    const summarySubtotal = document.getElementById('summary-subtotal')
    const trialDiscountRow = document.getElementById('trial-discount-row')
    const summaryTotal = document.getElementById('summary-total')
    const summaryTrialNote = document.getElementById('summary-trial-note')

    function updateSummary() {
      const checkedPlan = document.querySelector('input[name="plan"]:checked')
      if (!checkedPlan) return

      const name = checkedPlan.dataset.name
      const price = parseFloat(checkedPlan.dataset.price)
      const period = checkedPlan.dataset.period
      const trialDays = parseInt(checkedPlan.dataset.trial || '0', 10)
      const isCard = document.querySelector('input[name="payment_method"]:checked')?.value === 'card'

      summaryPlanName.textContent = name + ' Plan'
      summaryPlanPeriod.textContent = period
      summaryPlanPrice.textContent = '$' + price.toFixed(2)
      summarySubtotal.textContent = '$' + price.toFixed(2)

      if (trialDays > 0) {
        trialDiscountRow.classList.remove('hidden')
        summaryTrialNote.classList.remove('hidden')
        summaryTrialNote.textContent = 'Then $' + price.toFixed(2) + '/month after 3 days. Cancel anytime.'
        summaryTotal.textContent = '$0.00'
        submitText.textContent = isCard ? 'Start 3-Day Free Trial' : 'Continue with PayPal (Free Trial)'
      } else {
        trialDiscountRow.classList.add('hidden')
        summaryTrialNote.classList.add('hidden')
        summaryTotal.textContent = '$' + price.toFixed(2)
        submitText.textContent = isCard ? ('Pay $' + price.toFixed(2) + ' & Upgrade') : ('Pay $' + price.toFixed(2) + ' with PayPal')
      }
    }

    planRadios.forEach(r => r.addEventListener('change', updateSummary))

    methodRadios.forEach(r => r.addEventListener('change', () => {
      const isCard = r.value === 'card'
      cardFields.hidden = !isCard
      paypalFields.hidden = isCard

      cardNumberInput.required = isCard
      cardExpiryInput.required = isCard
      cardCvcInput.required = isCard

      updateSummary()
    }))

    // Card formatting
    cardNumberInput.addEventListener('input', e => {
      let value = e.target.value.replace(/\D/g, '').substring(0, 16)
      e.target.value = value.match(/.{1,4}/g)?.join(' ') || value

      if (value.startsWith('4')) {
        cardBrandBadge.textContent = 'VISA'
        cardBrandBadge.className = 'absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-blue-400'
      } else if (value.startsWith('5')) {
        cardBrandBadge.textContent = 'MASTERCARD'
        cardBrandBadge.className = 'absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-orange-400'
      } else if (value.startsWith('3')) {
        cardBrandBadge.textContent = 'AMEX'
        cardBrandBadge.className = 'absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-sky-400'
      } else {
        cardBrandBadge.textContent = 'CARD'
        cardBrandBadge.className = 'absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-neutral-400'
      }
    })

    cardExpiryInput.addEventListener('input', e => {
      let value = e.target.value.replace(/\D/g, '').substring(0, 4)
      if (value.length >= 2) {
        e.target.value = value.substring(0, 2) + '/' + value.substring(2)
      } else {
        e.target.value = value
      }
    })

    cardCvcInput.addEventListener('input', e => {
      e.target.value = e.target.value.replace(/\D/g, '').substring(0, 4)
    })

    // Demo card filler
    btnFillDemo?.addEventListener('click', () => {
      cardNumberInput.value = '4242 4242 4242 4242'
      cardExpiryInput.value = '12/28'
      cardCvcInput.value = '888'
      cardBrandBadge.textContent = 'VISA'
      cardBrandBadge.className = 'absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-blue-400'
      if (!document.getElementById('customer_name').value) {
        document.getElementById('customer_name').value = 'Jane Doe'
      }
      if (!document.getElementById('customer_email').value) {
        document.getElementById('customer_email').value = 'jane.doe@example.com'
      }
      formError.hidden = true
    })

    // Form submission with realistic feedback & AJAX
    form.addEventListener('submit', async event => {
      event.preventDefault()
      formError.hidden = true
      submitBtn.disabled = true

      const originalText = submitText.textContent
      submitText.innerHTML = `
        <span class="inline-flex items-center gap-2">
          <svg class="size-4 animate-spin" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
          Authorizing payment securely…
        </span>
      `

      const formData = new FormData(form)
      const payload = Object.fromEntries(formData.entries())

      try {
        const response = await fetch(form.action, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
          },
          body: JSON.stringify(payload)
        })

        const result = await response.json()

        if (!response.ok) {
          throw new Error(result.message || 'Payment processing failed. Please check your card information.')
        }

        submitText.innerHTML = `
          <span class="inline-flex items-center gap-2 text-emerald-300">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            Payment approved! Redirecting…
          </span>
        `

        setTimeout(() => {
          window.location.assign(result.redirect_url)
        }, 600)
      } catch (err) {
        formError.textContent = err.message
        formError.hidden = false
        submitBtn.disabled = false
        submitText.textContent = originalText
      }
    })

    updateSummary()
  </script>
</body>
</html>
