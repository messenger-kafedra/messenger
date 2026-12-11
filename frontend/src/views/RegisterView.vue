<script setup lang="ts">
import { ref } from 'vue'

const form = ref({
  name: '',
  username: '',
  password: '',
  confirm: '',
})

function onSubmit() {
  console.log('submit', { ...form })
}
</script>

<template>
  <div class="page">
    <header class="page__header">
      <span class="page__title">Регистрация</span>
      <button class="page__close" type="button" aria-label="Закрыть">
        <img class="page__cross" src="@/assets/images/icons/cross.svg" alt="" />
      </button>
    </header>

    <main class="page__inner">
      <section class="promo">
        <img class="promo__image" src="@/assets/images/orb.png" alt="" />
        <h1 class="promo__title">Мессенджер</h1>
      </section>

      <form class="form" @submit.prevent="onSubmit">
        <h2 class="form__title">Создать аккаунт</h2>

        <div class="form__field">
          <label class="form__label" for="name">Имя</label>
          <div class="form__input-wrapper">
            <input
              id="name"
              v-model="form.name"
              class="form__input"
              type="text"
              placeholder="Введите имя"
            />
            <img class="form__chevron" src="@/assets/images/icons/chevron.svg" alt="" />
          </div>
        </div>

        <div class="form__field">
          <label class="form__label" for="username">Username</label>
          <div class="form__input-wrapper">
            <input
              id="username"
              v-model="form.username"
              class="form__input"
              type="text"
              placeholder="Введите уникальный username"
            />
            <img class="form__chevron" src="@/assets/images/icons/chevron.svg" alt="" />
          </div>
        </div>

        <div class="form__field">
          <label class="form__label" for="password">Пароль</label>
          <div class="form__input-wrapper">
            <input
              id="password"
              v-model="form.password"
              class="form__input"
              type="password"
              placeholder="Придумайте надёжный пароль"
            />
            <img class="form__chevron" src="@/assets/images/icons/chevron.svg" alt="" />
          </div>
        </div>

        <div class="form__field">
          <label class="form__label" for="confirm">Пароль</label>
          <div class="form__input-wrapper">
            <input
              id="confirm"
              v-model="form.confirm"
              class="form__input"
              type="password"
              placeholder="Повторите свой пароль"
            />
            <img class="form__chevron" src="@/assets/images/icons/chevron.svg" alt="" />
          </div>
        </div>

        <p class="form__note">
          Согласие с <a class="form__link" href="/privacy">политикой конфиденциальности</a>
        </p>

        <button class="form__submit" type="submit">Войти</button>

        <p class="form__note">Уже есть аккаунт? <a class="form__link" href="/login">Войти</a></p>
      </form>
    </main>
  </div>
</template>

<style lang="scss" scoped>
@use '@/styles/variables' as *;

.page {
  display: flex;
  flex-direction: column;
  min-height: 100vh;

  &__header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 76px;
    padding: 0 40px;
    background-color: $surface;
  }
  &__title {
    font-size: 14px;
  }
  &__close {
    padding: 4px 8px;
    border: 0;
    background: transparent;
    font-size: 18px;
    cursor: pointer;
  }
  &__inner {
    display: flex;
    flex: 1;
    width: 100%;
    align-items: center;
    justify-content: center;
    gap: 204px;
    padding: 0 250px;
    background-color: $page-inner-bg;
  }
  &__cross {
    width: 10px;
    height: 10px;
  }
}

.promo {
  display: flex;
  flex-direction: column;
  align-items: center;

  &__image {
    width: 100%;
    max-width: 756px;
    height: auto;
  }
  &__title {
    margin: 0;
    font-size: 36px;
    font-weight: 900;
  }
}

.form {
  display: flex;
  flex-direction: column;
  gap: 20px;
  width: 100%;
  max-width: 520px;
  margin: 0 auto;

  &__title {
    padding-bottom: 8px;
    font-size: 26px;
    text-align: center;
  }

  &__field {
    display: flex;
    flex-direction: column;
    gap: 8px;
  }

  &__label {
    font-size: 14px;
    padding-left: 17px;
  }

  &__input-wrapper {
    position: relative;
    display: flex;
    align-items: center;
  }
  &__input {
    width: 100%;
    height: 44px;
    padding-left: 16px;
    border: 1px solid $input-stroke;
    border-radius: $radius-pill;
    background-image: linear-gradient(to bottom, $input-bg-from, $input-bg-to);
    outline: none;
    transition: border-color 0.2s ease;
  }

  &__chevron {
    position: absolute;
    right: 16px;
    top: 50%;
    transform: translateY(-50%);
    pointer-events: none;
  }

  &__input::placeholder {
    color: $placeholder;
    font-size: 14px;
  }

  &__input:focus {
    border-color: $button-from;
  }

  &__note {
    margin: 0;
    font-size: 14px;
    text-align: center;
  }

  &__link {
    text-decoration: none;
  }

  &__link:hover {
    text-decoration: underline;
  }

  &__submit {
    height: 48px;
    width: 270px;
    margin: 0 auto;
    border: none;
    border-radius: $radius-pill;
    background-image: linear-gradient(to right, $button-from, $button-to);
    color: $surface;
    box-shadow: 0 10px 15px -3px rgba(#3b82f6, 25%);
    font-weight: 600;
    cursor: pointer;
    transition: filter 0.2s ease;
  }

  &__submit:hover {
    filter: brightness(1.05);
  }
}

@media (max-width: 900px) {
  .page__inner {
    flex-direction: column;
    gap: 32px;
    padding: 24px 20px;
  }

  .promo {
    order: 2;
  }

  .promo__title {
    font-size: 32px;
  }
}
</style>
