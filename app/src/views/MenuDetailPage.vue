<template>
  <ion-page>
    <ion-header :translucent="true">
      <ion-toolbar>
        <ion-buttons slot="start">
          <ion-back-button default-href="/tabs/menu" />
        </ion-buttons>
        <ion-title>Detail Menu</ion-title>
      </ion-toolbar>
    </ion-header>

    <ion-content :fullscreen="true">
      <div v-if="item" class="wrap">
        <ion-card class="hero-card">
          <ion-img :src="item.imageUrl" :alt="item.name" />
        </ion-card>

        <div class="ion-padding">
          <ion-text>
            <h2 class="name">{{ item.name }}</h2>
          </ion-text>
          <ion-text color="medium">
            <p class="desc">{{ item.description }}</p>
          </ion-text>

          <ion-card class="info-card">
            <ion-card-content>
              <div class="row">
                <ion-text color="medium">Harga</ion-text>
                <ion-text color="primary" class="price">{{ formatIDR(item.price) }}</ion-text>
              </div>
              <div class="row">
                <ion-text color="medium">Jumlah</ion-text>
                <ion-buttons>
                  <ion-button fill="outline" size="small" @click="dec">
                    <ion-icon slot="icon-only" :icon="removeOutline" />
                  </ion-button>
                  <ion-button fill="clear" size="small" class="qty">{{ qty }}</ion-button>
                  <ion-button fill="outline" size="small" @click="inc">
                    <ion-icon slot="icon-only" :icon="addOutline" />
                  </ion-button>
                </ion-buttons>
              </div>
            </ion-card-content>
          </ion-card>

          <ion-button expand="block" @click="addToCart">
            Tambah ke Cart
          </ion-button>
        </div>
      </div>

      <div v-else class="ion-padding">
        <ion-text color="medium">
          <p>Menu tidak ditemukan.</p>
        </ion-text>
        <ion-button router-link="/tabs/menu" expand="block" fill="outline">Kembali</ion-button>
      </div>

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
  IonBackButton,
  IonButton,
  IonButtons,
  IonCard,
  IonCardContent,
  IonContent,
  IonHeader,
  IonIcon,
  IonImg,
  IonPage,
  IonText,
  IonTitle,
  IonToast,
  IonToolbar
} from '@ionic/vue';
import { computed, ref } from 'vue';
import { useRoute } from 'vue-router';
import { addOutline, removeOutline } from 'ionicons/icons';
import { menuItems } from '@/data/menu';
import { useCart } from '@/stores/cart';
import { formatIDR } from '@/utils/currency';

const route = useRoute();
const cart = useCart();

const id = computed(() => String(route.params.id || ''));
const item = computed(() => menuItems.find((m) => m.id === id.value) || null);

const qty = ref(1);
const toastOpen = ref(false);
const toastMessage = ref('');

function inc() {
  qty.value += 1;
}

function dec() {
  qty.value = Math.max(1, qty.value - 1);
}

function addToCart() {
  if (!item.value) return;
  cart.add(item.value, qty.value);
  toastMessage.value = 'Ditambahkan ke keranjang';
  toastOpen.value = true;
}
</script>

<style scoped>
.wrap {
  max-width: 720px;
  margin: 0 auto;
}

.hero-card {
  margin: 12px;
  border-radius: 18px;
  overflow: hidden;
}

.name {
  margin: 0;
  font-weight: 900;
  letter-spacing: -0.02em;
}

.desc {
  margin: 8px 0 0 0;
  line-height: 1.45;
}

.info-card {
  border-radius: 16px;
  margin: 16px 0;
}

.row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
}

.price {
  font-weight: 900;
}

.qty {
  min-width: 44px;
  font-weight: 900;
}
</style>

