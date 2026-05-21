import './bootstrap';

if (window?.location?.hostname === 'localhost') {
    const { protocol, pathname, search, hash, port } = window.location;
    const host = port ? `127.0.0.1:${port}` : '127.0.0.1';
    window.location.replace(`${protocol}//${host}${pathname}${search}${hash}`);
}
