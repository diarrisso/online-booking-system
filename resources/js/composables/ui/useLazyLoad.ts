import { onUnmounted, ref } from 'vue';

export function useLazyLoad() {
    const observer = ref<IntersectionObserver | null>(null);

    const lazyLoad = (target: HTMLElement, callback: () => void) => {
        if (!observer.value) {
            observer.value = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            callback();
                            observer.value?.unobserve(entry.target);
                        }
                    });
                },
                {
                    rootMargin: '50px',
                    threshold: 0.01,
                },
            );
        }

        observer.value.observe(target);
    };

    onUnmounted(() => {
        observer.value?.disconnect();
    });

    return {
        lazyLoad,
    };
}
