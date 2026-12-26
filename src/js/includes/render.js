/**
 * Mount / unmount a React tree on whichever React version WordPress ships.
 *
 * - React 18+ (WordPress 6.2+, including React 19): createRoot().
 * - React 17 (WordPress 5.9–6.1, still inside our "Requires at least"):
 *   the legacy render()/unmountComponentAtNode(), taken from wp.element and
 *   only called when createRoot() doesn't exist.
 */
const roots = new WeakMap();

export function mount(element, container) {
    const { createRoot, render } = wp.element;

    if (typeof createRoot === 'function') {
        let root = roots.get(container);

        if (!root) {
            root = createRoot(container);
            roots.set(container, root);
        }

        root.render(element);
        return;
    }

    render(element, container);
}

export function unmount(container) {
    if (!container) {
        return;
    }

    const root = roots.get(container);

    if (root) {
        root.unmount();
        roots.delete(container);
        return;
    }

    if (typeof wp.element.unmountComponentAtNode === 'function') {
        wp.element.unmountComponentAtNode(container);
    }
}
