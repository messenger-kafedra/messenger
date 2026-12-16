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
        <img class="page__cross" src="@/shared/assets/images/icons/cross.svg" alt="" />
      </button>
    </header>

    <main class="page__inner">
      <section class="promo">
        <img class="promo__image" src="@/shared/assets/images/orb.png" alt="" />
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
            <img class="form__chevron" src="@/shared/assets/images/icons/chevron.svg" alt="" />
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
            <img class="form__chevron" src="@/shared/assets/images/icons/chevron.svg" alt="" />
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
            <img class="form__chevron" src="@/shared/assets/images/icons/chevron.svg" alt="" />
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
            <img class="form__chevron" src="@/shared/assets/images/icons/chevron.svg" alt="" />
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