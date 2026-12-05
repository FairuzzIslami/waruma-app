@props([
    'type' => 'success',
    'title' => '',
    'message' => '',
    'timeout' => 4000
])

<div x-data="{
        show: false,
        alertType: '{{ $type }}',
        alertTitle: '{{ $title }}',
        msg: '{{ $message }}',
        timer: null,
        triggerAlert(pesan, tipe = 'success') {
            if (!pesan) return;
            clearTimeout(this.timer);
            this.alertType = tipe;

            if (tipe === 'error') {
                this.alertTitle = 'Tidak Bisa Diproses!';
            } else if (tipe === 'warning') {
                this.alertTitle = 'Peringatan Kadaluarsa!';
            } else if (tipe === 'info') {
                this.alertTitle = 'Informasi Sistem';
            } else {
                this.alertTitle = 'Berhasil!';
            }

            this.msg = pesan;
            this.show = true;
            this.timer = setTimeout(() => { this.show = false; }, {{ $timeout }});
        }
     }"
     x-init="if (msg.trim() !== '') { triggerAlert(msg, alertType); }"
     x-on:notif-sukses.window="triggerAlert($event.detail.message, 'success')"
     x-on:notif-error.window="triggerAlert($event.detail.message, 'error')"
     x-on:notif-warning.window="triggerAlert($event.detail.message, 'warning')"
     x-on:notif-info.window="triggerAlert($event.detail.message, 'info')"
     x-show="show"
     x-cloak
     x-transition:enter="transition ease-out duration-200 transform"
     x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
     x-transition:leave="transition ease-in duration-200 transform"
     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
     x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
     :class="{
        'bg-red-100 border-red-500 text-red-800 shadow-[3px_3px_0px_0px_rgba(239,68,68,1)]': alertType === 'error',
        'bg-amber-100 border-amber-500 text-amber-900 shadow-[3px_3px_0px_0px_rgba(245,158,11,1)]': alertType === 'warning',
        'bg-sky-100 border-sky-500 text-sky-900 shadow-[3px_3px_0px_0px_rgba(14,165,233,1)]': alertType === 'info',
        'bg-emerald-100 border-emerald-500 text-emerald-800 shadow-[3px_3px_0px_0px_rgba(16,185,129,1)]': alertType === 'success'
     }"
     class="fixed top-20 right-5 z-[9999] max-w-sm w-full border-2 p-4 rounded-xl flex items-start justify-between gap-3 transition-all">

    <div class="flex items-start gap-3">
        <div :class="{
                'bg-red-500': alertType === 'error',
                'bg-amber-500': alertType === 'warning',
                'bg-sky-500': alertType === 'info',
                'bg-emerald-500': alertType === 'success'
             }"
             class="text-white rounded-full w-6 h-6 flex items-center justify-center shrink-0 font-bold text-xs mt-0.5">
            <span x-text="alertType === 'error' ? '!' : (alertType === 'warning' ? '⚠' : (alertType === 'info' ? 'i' : '✓'))"></span>
        </div>
        <div>
            <h4 class="font-headline font-bold text-sm" x-text="alertTitle"></h4>
            <p x-text="msg" class="text-xs font-medium mt-0.5 opacity-90"></p>
        </div>
    </div>

    <button type="button"
            @click="show = false"
            class="text-xs font-bold opacity-60 hover:opacity-100 cursor-pointer p-1">
        ✕
    </button>
</div>
