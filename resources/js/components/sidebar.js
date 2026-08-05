export function initSidebar() {
    const openSidebarButton =
        document.getElementById('openSidebar');
    const closeSidebarButton =
        document.getElementById('closeSidebar');
    const mobileSidebar =
        document.getElementById('mobileSidebar');
    const sidebarOverlay =
        document.getElementById('sidebarOverlay');
    if (!mobileSidebar || !sidebarOverlay) {
        return;
    }

    const openSidebar = () => {
        mobileSidebar.classList.remove(
            '-translate-x-full'
        );
        sidebarOverlay.classList.remove(
            'hidden'
        );
    };

    const closeSidebar = () => {
        mobileSidebar.classList.add(
            '-translate-x-full'
        );
        sidebarOverlay.classList.add(
            'hidden'
        );
    };

    openSidebarButton?.addEventListener(
        'click',
        openSidebar
    );
    closeSidebarButton?.addEventListener(
        'click',
        closeSidebar
    );
    sidebarOverlay.addEventListener(
        'click',
        closeSidebar
    );
    document.addEventListener(
        'keydown',
        (event) => {
            if (event.key === 'Escape') {
                closeSidebar();
            }
        }
    );
}