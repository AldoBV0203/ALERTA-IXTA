self.addEventListener('install', (event) => {
    event.waitUntil(self.skipWaiting());
});

self.addEventListener('activate', (event) => {
    event.waitUntil(self.clients.claim());
});

self.addEventListener('push', (event) => {
    if (!event.data) return;

    let datos;

    try {
        datos = event.data.json();
    } catch {
        return;
    }

    if (datos.destino !== '/policia') return;

    event.waitUntil(
        self.registration.showNotification(
            datos.titulo || 'ALERTA IXTA',
            {
                body: datos.cuerpo || 'Hay una nueva alerta para atender.',
                data: { destino: '/policia' },
                tag: `alerta-policia-${datos.alertaId || 'nueva'}`,
                renotify: true,
            }
        )
    );
});

self.addEventListener('notificationclick', (event) => {
    event.notification.close();

    event.waitUntil((async () => {
        const ventanas = await self.clients.matchAll({
            type: 'window',
            includeUncontrolled: true,
        });

        const pagina = ventanas.find((ventana) =>
            new URL(ventana.url).pathname === '/policia'
        );

        if (pagina) {
            await pagina.focus();
        } else {
            await self.clients.openWindow('/policia');
        }
    })());
});