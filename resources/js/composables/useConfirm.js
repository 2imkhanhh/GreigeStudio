import { reactive } from 'vue';

const state = reactive({
    open: false,
    title: 'Xác nhận thao tác',
    message: '',
    confirmLabel: 'Xác nhận',
    cancelLabel: 'Hủy',
});

let resolver = null;

export function useConfirm() {
    const askConfirm = (message, options = {}) => {
        state.title = options.title || 'Xác nhận xóa';
        state.message = message;
        state.confirmLabel = options.confirmLabel || 'Xóa';
        state.cancelLabel = options.cancelLabel || 'Hủy';
        state.open = true;

        return new Promise((resolve) => {
            resolver = resolve;
        });
    };

    const resolveConfirm = (value) => {
        state.open = false;
        if (resolver) {
            resolver(value);
            resolver = null;
        }
    };

    return {
        confirmState: state,
        askConfirm,
        resolveConfirm,
    };
}

