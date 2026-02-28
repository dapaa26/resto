<template>
  <ion-page>
    <ion-header :translucent="true">
      <ion-toolbar>
        <ion-title>Menu</ion-title>
      </ion-toolbar>
      <ion-toolbar>
        <ion-searchbar
          v-model="q"
          placeholder="Cari menu..."
          :debounce="200"
          inputmode="search"
        />
      </ion-toolbar>
    </ion-header>

    <ion-content :fullscreen="true">
      <ion-list inset>
        <ion-item
          v-for="m in filtered"
          :key="m.id"
          button
          detail
          @click="openDetail(m.id)"
        >
          <ion-thumbnail slot="start">
            <ion-img :src="m.imageUrl" :alt="m.name" />
          </ion-thumbnail>
          <ion-label>
            <h2 class="title">{{ m.name }}</h2>
            <p class="subtitle">{{ m.category }}</p>
            <p class="price">{{ formatIDR(m.price) }}</p>
          </ion-label>
          <ion-button
            slot="end"
            size="small"
            @click.stop="addToCart(m.id)"
          >
            Tambah
          </ion-button>
        </ion-item>
      </ion-list>

      <ion-toast
        :is-open="toastOpen"
        :message="toastMessage"
        duration="1400"
        @didDismiss="toastOpen = false"
      />
    </ion-content>
  </ion-page>
</template>

<script setup lang="ts">
import {
  IonButton,
  IonContent,
  IonHeader,
  IonImg,
  IonItem,
  IonLabel,
  IonList,
  IonPage,
  IonSearchbar,
  IonThumbnail,
  IonTitle,
  IonToast,
  IonToolbar
} from '@ionic/vue';
import { computed, ref } from 'vue';
import { useRouter } from 'vue-router';
import { menuItems } from '@/data/menu';
import { useCart } from '@/stores/cart';
import { formatIDR } from '@/utils/currency';

const router = useRouter();
const cart = useCart();

const q = ref('');
const toastOpen = ref(false);
const toastMessage = ref('');

const filtered = computed(() => {
  const query = q.value.trim().toLowerCase();
  if (!query) return menuItems;
  return menuItems.filter((m) => {
    return (
      m.name.toLowerCase().includes(query) ||
      m.category.toLowerCase().includes(query)
    );
  });
});

function openDetail(id: string) {
  router.push(`/tabs/menu/${id}`);
}

function addToCart(id: string) {
  const item = menuItems.find((m) => m.id === id);
  if (!item) return;
  cart.add(item, 1);
  toastMessage.value = 'Ditambahkan ke keranjang';
  toastOpen.value = true;
}
</script>

<style scoped>
.title {
  font-weight: 800;
}
.subtitle {
  margin-top: 2px;
}
.price {
  margin-top: 6px;
  font-weight: 800;
  color: var(--ion-color-primary);
}
</style>

