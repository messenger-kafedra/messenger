<script setup lang="ts">
import { ref } from 'vue'

const form = ref({
  login: '',
  password: '',
})

function onSubmit() {
  console.log('submit', { ...form })
}
</script>

<template>
  <div class="page">
    <header class="page__header">
      <span class="page__title">Авторизация</span>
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
        <h2 class="form__title">Войти в аккаунт</h2>

        <div class="form__field">
          <label class="form__label" for="login">Номер телефона/логин</label>
          <div class="form__input-wrapper">
            <input
              id="login"
              v-model="form.login"
              class="form__input"
              type="text"
              placeholder="Введите номер телефона/логин"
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
              placeholder="Введите пароль"
            />
            <img class="form__chevron" src="@/shared/assets/images/icons/chevron.svg" alt="" />
          </div>
          <a class="form__forgot" href="/reset">Забыли пароль?</a>
        </div>

        <button class="form__submit" type="submit">Войти</button>

        <p class="form__note">
          У меня нет аккаунта? <a class="form__link" href="/register">Зарегистрироваться</a>
        </p>
      </form>
    </main>
  </div>
</template>