export type MenuCategory = 'Burger' | 'Pizza' | 'Rice' | 'Snack' | 'Drink' | 'Dessert';

export type MenuItem = {
  id: string;
  name: string;
  price: number; // IDR
  category: MenuCategory;
  description: string;
  imageUrl: string;
  popular?: boolean;
};

export const menuItems: MenuItem[] = [
  {
    id: 'classic-burger',
    name: 'Classic Beef Burger',
    price: 42000,
    category: 'Burger',
    description: 'Burger daging sapi juicy dengan keju, selada segar, tomat, dan saus spesial restoran.',
    imageUrl:
      'https://images.unsplash.com/photo-1550547660-d9450f859349?auto=format&fit=crop&w=1200&q=60',
    popular: true
  },
  {
    id: 'spicy-chicken-burger',
    name: 'Spicy Chicken Burger',
    price: 39000,
    category: 'Burger',
    description: 'Ayam crispy pedas, coleslaw, dan mayo creamy. Pedasnya pas, gurihnya nendang.',
    imageUrl:
      'https://images.unsplash.com/photo-1561758033-d89a9ad46330?auto=format&fit=crop&w=1200&q=60',
    popular: true
  },
  {
    id: 'pepperoni-pizza',
    name: 'Pepperoni Pizza',
    price: 75000,
    category: 'Pizza',
    description: 'Pepperoni melimpah, mozzarella meleleh, dan saus tomat klasik. Diameter 10 inch.',
    imageUrl:
      'https://images.unsplash.com/photo-1542281286-9e0a16bb7366?auto=format&fit=crop&w=1200&q=60',
    popular: true
  },
  {
    id: 'mushroom-pizza',
    name: 'Mushroom Truffle Pizza',
    price: 82000,
    category: 'Pizza',
    description: 'Jamur panggang dengan aroma truffle, creamy sauce, dan keju mozzarella.',
    imageUrl:
      'https://images.unsplash.com/photo-1548366086-7f1b76106622?auto=format&fit=crop&w=1200&q=60'
  },
  {
    id: 'fried-rice-seafood',
    name: 'Nasi Goreng Seafood',
    price: 48000,
    category: 'Rice',
    description: 'Nasi goreng harum dengan udang dan cumi, disajikan dengan telur dan acar.',
    imageUrl:
      'https://images.unsplash.com/photo-1604908554007-0b4f65b527a5?auto=format&fit=crop&w=1200&q=60',
    popular: true
  },
  {
    id: 'chicken-katsu-rice',
    name: 'Chicken Katsu Rice',
    price: 45000,
    category: 'Rice',
    description: 'Chicken katsu renyah dengan saus kari ringan dan nasi hangat.',
    imageUrl:
      'https://images.unsplash.com/photo-1606755962773-d324e09c4f28?auto=format&fit=crop&w=1200&q=60'
  },
  {
    id: 'french-fries',
    name: 'French Fries',
    price: 22000,
    category: 'Snack',
    description: 'Kentang goreng renyah dengan bumbu signature. Cocok buat sharing.',
    imageUrl:
      'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?auto=format&fit=crop&w=1200&q=60',
    popular: true
  },
  {
    id: 'onion-rings',
    name: 'Onion Rings',
    price: 24000,
    category: 'Snack',
    description: 'Bawang bombay iris tebal, balutan tepung crispy, disajikan dengan saus BBQ.',
    imageUrl:
      'https://images.unsplash.com/photo-1604908176997-125f25cc5004?auto=format&fit=crop&w=1200&q=60'
  },
  {
    id: 'iced-lemon-tea',
    name: 'Iced Lemon Tea',
    price: 18000,
    category: 'Drink',
    description: 'Teh lemon dingin yang segar, cocok untuk menemani menu apapun.',
    imageUrl:
      'https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=1200&q=60'
  },
  {
    id: 'iced-coffee-latte',
    name: 'Iced Coffee Latte',
    price: 28000,
    category: 'Drink',
    description: 'Latte dingin creamy dengan espresso yang smooth.',
    imageUrl:
      'https://images.unsplash.com/photo-1517701604599-bb29b565090c?auto=format&fit=crop&w=1200&q=60',
    popular: true
  },
  {
    id: 'choco-brownie',
    name: 'Choco Brownie',
    price: 30000,
    category: 'Dessert',
    description: 'Brownie cokelat lembut dengan topping cokelat. Manisnya pas.',
    imageUrl:
      'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=1200&q=60'
  },
  {
    id: 'vanilla-ice-cream',
    name: 'Vanilla Ice Cream',
    price: 25000,
    category: 'Dessert',
    description: 'Es krim vanilla creamy, disajikan dingin dan lembut.',
    imageUrl:
      'https://images.unsplash.com/photo-1497034825429-c343d7c6a68f?auto=format&fit=crop&w=1200&q=60'
  }
];

export const menuCategories: MenuCategory[] = ['Burger', 'Pizza', 'Rice', 'Snack', 'Drink', 'Dessert'];

