@extends('layout.dashboard')

@section('content')

    <div class="page-header">
        <div>
            <h1 class="page-title">Booking Ticket</h1>
            <p class="page-subtitle">
                Periksa detail penerbangan dan lengkapi proses booking Anda.
            </p>
        </div>
    </div>

    <div style="display:grid; grid-template-columns: 1.1fr 1.4fr; gap:24px; align-items:start;">

        <!-- LEFT SIDE -->
        <div style="display:flex; flex-direction:column; gap:20px;">

            <!-- FLIGHT DETAIL -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Flight Detail</div>
                </div>

                <div style="display:flex; flex-direction:column; gap:18px;">

                    <div style="display:flex; justify-content:space-between; gap:20px;">
                        <div>
                            <div style="font-size:12px; color:#94a3b8;">Airline</div>
                            <div style="font-size:15px; font-weight:600;">
                                {{ $schedule->plane->airline->name }}
                            </div>
                        </div>

                        <div>
                            <div style="font-size:12px; color:#94a3b8;">Plane</div>
                            <div style="font-size:15px; font-weight:600;">
                                {{ $schedule->plane->name }}
                            </div>
                        </div>
                    </div>

                    <div style="padding:18px; border-radius:18px; background:#f8fafc; border:1px solid #e2e8f0;">
                        <div style="font-size:12px; color:#94a3b8; margin-bottom:8px;">Route</div>

                        <div style="display:flex; align-items:center; justify-content:space-between; gap:16px;">
                            <div>
                                <div style="font-size:22px; font-weight:700; color:#0f172a;">
                                    {{ $schedule->origin->name }}
                                </div>
                                <div style="font-size:12px; color:#64748b;">Origin</div>
                            </div>

                            <div style="font-size:24px; color:#94a3b8;">✈</div>

                            <div style="text-align:right;">
                                <div style="font-size:22px; font-weight:700; color:#0f172a;">
                                    {{ $schedule->destination->name }}
                                </div>
                                <div style="font-size:12px; color:#64748b;">Destination</div>
                            </div>
                        </div>
                    </div>

                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                        <div style="padding:16px; border-radius:16px; background:#f8fafc;">
                            <div style="font-size:12px; color:#94a3b8;">Departure</div>
                            <div style="margin-top:6px; font-size:14px; font-weight:600;">
                                {{ \Carbon\Carbon::parse($schedule->departure_time)->format('d M Y') }}
                            </div>
                            <div style="font-size:18px; font-weight:700; margin-top:2px;">
                                {{ \Carbon\Carbon::parse($schedule->departure_time)->format('H:i') }}
                            </div>
                        </div>

                        <div style="padding:16px; border-radius:16px; background:#f8fafc;">
                            <div style="font-size:12px; color:#94a3b8;">Arrival</div>
                            <div style="margin-top:6px; font-size:14px; font-weight:600;">
                                {{ \Carbon\Carbon::parse($schedule->arrival_time)->format('d M Y') }}
                            </div>
                            <div style="font-size:18px; font-weight:700; margin-top:2px;">
                                {{ \Carbon\Carbon::parse($schedule->arrival_time)->format('H:i') }}
                            </div>
                        </div>
                    </div>

                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <div style="font-size:12px; color:#94a3b8;">Price per Ticket</div>
                            <div style="font-size:24px; font-weight:700; color:#2563eb;">
                                Rp {{ number_format($schedule->price) }}
                            </div>
                        </div>

                        <div>
                            @if ($schedule->available_seats > 0)
                                <span class="badge badge-success">
                                    {{ $schedule->available_seats }} Seats Available
                                </span>
                            @else
                                <span class="badge badge-danger">Full</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- ERROR -->
            @if (session('error'))
                <div class="alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-error">
                    <ul style="padding-left:18px; display:flex; flex-direction:column; gap:6px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <!-- RIGHT SIDE -->
        <div class="card">
            <div class="card-header">
                <div class="card-title">Booking Form</div>
            </div>

            <form action="{{ route('customer.booking.store') }}" method="POST" enctype="multipart/form-data"
                style="display:flex; flex-direction:column; gap:24px;">
                @csrf

                <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">

                <!-- QTY -->
                <div>
                    <label style="display:block; margin-bottom:10px;">Jumlah Tiket</label>

                    <input type="number"
                        name="qty"
                        min="1"
                        max="{{ $schedule->available_seats }}"
                        value="1"
                        required
                        style="width:100%;">
                </div>

                <!-- TOTAL -->
                <div style="padding:22px; border-radius:20px; background:linear-gradient(135deg, #eff6ff, #dbeafe); border:1px solid #bfdbfe;">
                    <div style="font-size:13px; color:#64748b; margin-bottom:6px;">
                        Estimasi Total Pembayaran
                    </div>

                    <div style="font-size:30px; font-weight:700; color:#1d4ed8;">
                        Rp <span id="total">{{ number_format($schedule->price) }}</span>
                    </div>
                </div>

                <!-- PAYMENT -->
                <div>
                    <label style="display:block; margin-bottom:14px;">Pilih Metode Pembayaran</label>

                    <div style="display:flex; flex-direction:column; gap:12px;">
                        @foreach ($payments as $payment)
                            <label style="
                                display:flex;
                                align-items:center;
                                gap:14px;
                                padding:14px 16px;
                                border:1px solid #e2e8f0;
                                border-radius:16px;
                                cursor:pointer;
                                transition:0.2s;
                                background:#fff;
                            " onmouseover="this.style.borderColor='#93c5fd'; this.style.background='#f8fafc';"
                                onmouseout="this.style.borderColor='#e2e8f0'; this.style.background='#fff';">

                                <input type="radio" name="payment_id" value="{{ $payment->id }}" required>

                                <img src="{{ $payment->logo ? asset('storage/' . $payment->logo) : asset('images/default-payment.png') }}"
                                    alt="logo"
                                    width="48"
                                    height="48"
                                    style="border-radius:12px; object-fit:cover; background:#f8fafc; padding:6px; border:1px solid #e2e8f0;">

                                <div>
                                    <div style="font-size:14px; font-weight:600;">
                                        {{ $payment->name }}
                                    </div>

                                    @if ($payment->no)
                                        <div style="font-size:12px; color:#64748b; margin-top:4px;">
                                            {{ $payment->no }}
                                        </div>
                                    @endif
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- FILE -->
                <div>
                    <label style="display:block; margin-bottom:10px;">
                        Upload Bukti Pembayaran
                    </label>

                    <input type="file"
                        name="payment_proof"
                        accept="image/*"
                        required
                        style="width:100%; padding:12px; border:1px dashed #cbd5e1; border-radius:16px; background:#f8fafc;">
                </div>

                <!-- BUTTON -->
                <div style="display:flex; justify-content:flex-end;">
                    <button type="submit" style="min-width:220px;">
                        Konfirmasi Booking
                    </button>
                </div>
            </form>
        </div>
    </div>

    <style>
        @media (max-width: 950px) {
            .booking-layout {
                grid-template-columns: 1fr !important;
            }
        }
    </style>

    <!-- SCRIPT -->
    <script>
        const price = {{ $schedule->price }};
        const qtyInput = document.querySelector('input[name="qty"]');
        const totalEl = document.getElementById('total');

        qtyInput.addEventListener('input', function() {
            let qty = this.value || 1;
            let total = price * qty;

            totalEl.innerText = total.toLocaleString('id-ID');
        });
    </script>

@endsection