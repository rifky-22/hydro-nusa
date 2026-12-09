import './bootstrap';
import { createApp } from 'vue';
import SiteHeader from './components/SiteHeader.vue';
import LoginModal from './components/LoginModal.vue';
import ChatWidget from './components/ChatWidget.vue';
import ProductCatalog from './components/ProductCatalog.vue';
import FlashToast from './components/FlashToast.vue';

function mountVueComponent(selector, Component) {
    const el = document.querySelector(selector);
    if (!el) return;

    const rawProps = el.dataset.props;
    const props = rawProps ? JSON.parse(rawProps) : {};
    createApp(Component, props).mount(el);
}

mountVueComponent('#vue-flash-toast', FlashToast);
mountVueComponent('#vue-navbar', SiteHeader);
mountVueComponent('#vue-login-modal', LoginModal);
mountVueComponent('#vue-chat-widget', ChatWidget);
mountVueComponent('#vue-product-catalog', ProductCatalog);
