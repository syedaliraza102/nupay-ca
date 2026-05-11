@if ($errors->any())
    @php
        session()->flash('error', collect($errors->all())->first());
    @endphp
@endif
<div
    x-data="toastComponent()"
    x-init="
        @if(session('success')) showToast('success', '{{ session('success') }}'); @endif
        @if(session('error')) showToast('error', '{{ session('error') }}'); @endif
        @if(session('warning')) showToast('warning', '{{ session('warning') }}'); @endif
    "
>
    <template x-for="(toast, index) in toasts" :key="index">
        <div class="fixed top-5 right-5 z-50">
            <div
                x-show="toast.visible"
                x-transition.opacity.duration.300ms
                class="flex items-center gap-3 px-4 py-3 rounded-lg text-white min-w-[200px]"
                :class="{
                    'bg-green-600': toast.type === 'success',
                    'bg-orange-400': toast.type === 'warning',
                    'bg-red-600': toast.type === 'error'
                }"
            >
                <template x-if="toast.type === 'success'">
                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z"/>
                    </svg>
                    <span class="sr-only">Check icon</span>
                </template>
                <template x-if="toast.type === 'error'">
                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 11.793a1 1 0 1 1-1.414 1.414L10 11.414l-2.293 2.293a1 1 0 0 1-1.414-1.414L8.586 10 6.293 7.707a1 1 0 0 1 1.414-1.414L10 8.586l2.293-2.293a1 1 0 0 1 1.414 1.414L11.414 10l2.293 2.293Z"/>
                    </svg>
                    <span class="sr-only">Error icon</span>
                </template>
                <template x-if="toast.type === 'warning'">
                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM10 15a1 1 0 1 1 0-2 1 1 0 0 1 0 2Zm1-4a1 1 0 0 1-2 0V6a1 1 0 0 1 2 0v5Z"/>
                    </svg>
                    <span class="sr-only">Warning icon</span>
                </template>
                <span x-text="toast.message" class="text-sm font-normal"></span>
            </div>
        </div>
    </template>
</div>
@section('componentJS')
<script>
    function toastComponent() {
        return {
            toasts: [],
            showToast(type, message) {
                const toast = Alpine.reactive({
                    type,
                    message,
                    visible: true
                });

                this.toasts.push(toast);

                setTimeout(() => {
                    toast.visible = false;

                    // Optionally remove it from the array after transition
                    setTimeout(() => {
                        const index = this.toasts.indexOf(toast);
                        if (index !== -1) this.toasts.splice(index, 1);
                    }, 300);
                }, 2500);
            }
        };
    }

    // Allow global usage from JS
    document.addEventListener('alpine:init', () => {
        window.showToast = (type, message) => {
            document.querySelectorAll('[x-data]').forEach(el => {
                // Ensure Alpine has initialized this component
                if (el._x_dataStack) {
                    const data = el._x_dataStack[0];

                    if (typeof data.showToast === 'function') {
                        data.showToast(type, message);
                        console.log('Toast triggered');
                    }
                }
            });
        };
    });

// How to show using JS
// window.onload = () => {
//         showToast('error', 'Profile updated');
// };
</script>

@endsection
