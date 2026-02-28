<template>
  <ion-page>
    <ion-header :translucent="true">
      <ion-toolbar>
        <ion-title>Home</ion-title>
      </ion-toolbar>
    </ion-header>

    <ion-content :fullscreen="true">
      <ion-header collapse="condense">
        <ion-toolbar>
          <ion-title size="large">Mobile Resto</ion-title>
        </ion-toolbar>
      </ion-header>

      <div class="ion-padding">
        <ion-card class="promo-card">
          <div class="promo-bg"></div>
          <ion-card-content class="promo-content">
            <ion-text color="light">
              <h2 class="promo-title">Promo Hari Ini</h2>
              <p class="promo-sub">Diskon 20% untuk menu populer. Min. pembelian Rp 50.000</p>
            </ion-text>
            <ion-button size="small" color="light" fill="solid" @click="goMenu">
              Lihat Menu
            </ion-button>
          </ion-card-content>
        </ion-card>

        <ion-text>
          <h3 class="section-title">Kategori</h3>
        </ion-text>
        <div class="chips">
          <ion-chip
            :outline="selectedCategory !== null"
            :color="selectedCategory === null ? 'primary' : undefined"
            @click="selectedCategory = null"
          >
            <ion-label>Semua</ion-label>
          </ion-chip>
          <ion-chip
            v-for="c in menuCategories"
            :key="c"
            :outline="selectedCategory !== c"
            :color="selectedCategory === c ? 'primary' : undefined"
            @click="selectedCategory = c"
          >
            <ion-label>{{ c }}</ion-label>
          </ion-chip>
        </div>

        <div class="section-head">
          <ion-text>
            <h3 class="section-title">Menu Populer</h3>
          </ion-text>
          <ion-button size="small" fill="clear" @click="goMenu">Lihat semua</ion-button>
        </div>

        <ion-grid>
          <ion-row>
            <ion-col
              v-for="item in popularFiltered"
              :key="item.id"
              size="12"
              size-sm="6"
            >
              <ion-card class="menu-card" button @click="openDetail(item.id)">
                <ion-img :src="item.imageUrl" :alt="item.name" />
                <ion-card-header>
                  <ion-card-title class="menu-title">{{ item.name }}</ion-card-title>
                </ion-card-header>
                <ion-card-content>
                  <div class="menu-meta">
                    <ion-text color="medium">{{ item.category }}</ion-text>
                    <ion-text color="primary" class="price">{{ formatIDR(item.price) }}</ion-text>
                  </div>
                </ion-card-content>
              </ion-card>
            </ion-col>
          </ion-row>
        </ion-grid>
      </div>
    </ion-content>
  </ion-page>
</template>

<script setup lang="ts">
import {
  IonButton,
  IonCard,
  IonCardContent,
  IonCardHeader,
  IonCardTitle,
  IonChip,
  IonCol,
  IonContent,
  IonGrid,
  IonHeader,
  IonImg,
  IonLabel,
  IonPage,
  IonRow,
  IonText,
  IonTitle,
  IonToolbar
} from '@ionic/vue';
import { computed, ref } from 'vue';
import { useRouter } from 'vue-router';
import { menuCategories, menuItems, type MenuCategory } from '@/data/menu';
import { formatIDR } from '@/utils/currency';

const router = useRouter();
const selectedCategory = ref<MenuCategory | null>(null);

const popularFiltered = computed(() => {
  const base = menuItems.filter((m) => m.popular);
  if (!selectedCategory.value) return base;
  return base.filter((m) => m.category === selectedCategory.value);
});

function goMenu() {
  router.push('/tabs/menu');
}

function openDetail(id: string) {
  router.push(`/tabs/menu/${id}`);
}
</script>

<style scoped>
.promo-card {
  position: relative;
  overflow: hidden;
  border-radius: 18px;
}

.promo-bg {
  position: absolute;
  inset: 0;
  background: radial-gradient(1200px 400px at 0% 0%, rgba(255, 196, 9, 0.55), transparent 60%),
    radial-gradient(1200px 500px at 100% 0%, rgba(56, 128, 255, 0.65), transparent 60%),
    linear-gradient(135deg, #111827, #0b1220);
}

.promo-content {
  position: relative;
  display: grid;
  gap: 10px;
  padding: 18px;
}

.promo-title {
  margin: 0;
  font-weight: 800;
  letter-spacing: -0.02em;
}

.promo-sub {
  margin: 0;
  opacity: 0.9;
}

.section-title {
  margin: 14px 0 10px 0;
  font-size: 18px;
  font-weight: 800;
}

.section-head {
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.chips {
  display: flex;
  gap: 8px;
  overflow-x: auto;
  padding-bottom: 6px;
}

.menu-card {
  border-radius: 16px;
  overflow: hidden;
}

.menu-title {
  font-size: 16px;
  font-weight: 800;
}

.menu-meta {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
}

.price {
  font-weight: 800;
}
</style>

