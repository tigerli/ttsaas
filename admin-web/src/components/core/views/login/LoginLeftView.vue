<!-- 登录、注册、忘记密码左侧背景 -->
<template>
  <div class="login-left-view">
    <div class="login-grid"></div>
    <div class="glow glow-primary"></div>
    <div class="glow glow-soft"></div>

    <div class="logo">
      <ArtLogo class="icon" size="46" />
      <h1 class="title">{{ AppConfig.systemInfo.name }}</h1>
    </div>

    <section class="hero-copy">
      <h2>{{ t('login.leftView.title') }}</h2>
      <p>{{ t('login.leftView.subTitle') }}</p>
    </section>

    <div class="platform-map">
      <div class="orbit orbit-one"></div>
      <div class="orbit orbit-two"></div>

      <div class="node node-main">
        <div class="node-icon">
          <ArtSvgIcon icon="ri:dashboard-3-line" />
        </div>
        <div>
          <strong :title="t('login.leftView.centerTitle')">{{ t('login.leftView.centerTitle') }}</strong>
          <span :title="t('login.leftView.centerSubTitle')">{{ t('login.leftView.centerSubTitle') }}</span>
        </div>
      </div>

      <div class="node node-tenant">
        <ArtSvgIcon icon="ri:flashlight-line" />
        <span :title="t('login.leftView.quick')">{{ t('login.leftView.quick') }}</span>
      </div>
      <div class="node node-app">
        <ArtSvgIcon icon="ri:shield-check-line" />
        <span :title="t('login.leftView.safe')">{{ t('login.leftView.safe') }}</span>
      </div>
      <div class="node node-auth">
        <ArtSvgIcon icon="ri:lock-password-line" />
        <span :title="t('login.leftView.permission')">{{ t('login.leftView.permission') }}</span>
      </div>
      <div class="node node-data">
        <ArtSvgIcon icon="ri:line-chart-line" />
        <span :title="t('login.leftView.clear')">{{ t('login.leftView.clear') }}</span>
      </div>

      <div class="metric-card metric-top">
        <span :title="t('login.leftView.experienceLabel')">
          {{ t('login.leftView.experienceLabel') }}
        </span>
        <strong :title="t('login.leftView.experienceValue')">
          {{ t('login.leftView.experienceValue') }}
        </strong>
      </div>
      <div class="metric-card metric-bottom">
        <span :title="t('login.leftView.stableLabel')">{{ t('login.leftView.stableLabel') }}</span>
        <strong :title="t('login.leftView.stableValue')">{{ t('login.leftView.stableValue') }}</strong>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
  import AppConfig from '@/config'
  import { useI18n } from 'vue-i18n'

  const { t } = useI18n()

  defineProps<{
    hideContent?: boolean
  }>()
</script>

<style lang="scss" scoped>
  .login-left-view {
    position: relative;
    box-sizing: border-box;
    width: 65vw;
    height: 100%;
    padding: 28px 34px;
    overflow: hidden;
    background:
      radial-gradient(circle at 78% 10%, rgb(92 131 255 / 16%), transparent 28%),
      radial-gradient(circle at 12% 86%, rgb(0 206 209 / 12%), transparent 24%),
      linear-gradient(135deg, #f7faff 0%, #edf4ff 48%, #f8fbff 100%);

    .login-grid {
      position: absolute;
      inset: 0;
      background-image:
        linear-gradient(rgb(92 131 255 / 7%) 1px, transparent 1px),
        linear-gradient(90deg, rgb(92 131 255 / 7%) 1px, transparent 1px);
      background-size: 44px 44px;
      mask-image: linear-gradient(90deg, #000 0%, rgb(0 0 0 / 70%) 58%, transparent 100%);
    }

    .glow {
      position: absolute;
      border-radius: 999px;
      filter: blur(2px);
      pointer-events: none;
    }

    .glow-primary {
      top: 72px;
      right: 78px;
      width: 180px;
      height: 180px;
      background: rgb(92 131 255 / 10%);
    }

    .glow-soft {
      bottom: -80px;
      left: -40px;
      width: 260px;
      height: 260px;
      background: rgb(0 206 209 / 10%);
    }

    .logo {
      position: relative;
      z-index: 3;
      display: flex;
      align-items: center;

      .title {
        margin-left: 12px;
        font-size: 20px;
        font-weight: 600;
        color: #182033;
      }
    }

    .hero-copy {
      position: relative;
      z-index: 3;
      width: min(520px, 58%);
      margin-top: 13vh;
      animation: slideUp 0.6s ease forwards;

      h2 {
        margin: 0 0 12px;
        font-size: 42px;
        line-height: 1.15;
        color: #141b34;
        letter-spacing: 0;
      }

      p {
        width: min(460px, 100%);
        margin: 0;
        font-size: 15px;
        line-height: 1.8;
        color: #647087;
      }
    }

    .platform-map {
      position: absolute;
      top: 50%;
      right: 9%;
      z-index: 2;
      width: 440px;
      height: 360px;
      transform: translateY(-42%);
      animation: fadeIn 0.7s ease forwards;

      .orbit {
        position: absolute;
        inset: 50%;
        border: 1px solid rgb(92 131 255 / 18%);
        border-radius: 999px;
        transform: translate(-50%, -50%);
      }

      .orbit-one {
        width: 320px;
        height: 170px;
      }

      .orbit-two {
        width: 390px;
        height: 230px;
        transform: translate(-50%, -50%) rotate(-12deg);
      }
    }

    .node,
    .metric-card {
      position: absolute;
      box-sizing: border-box;
      background: rgb(255 255 255 / 76%);
      border: 1px solid rgb(92 131 255 / 14%);
      box-shadow: 0 18px 45px rgb(70 98 160 / 12%);
      backdrop-filter: blur(14px);
    }

    .node {
      display: flex;
      align-items: center;
      gap: 10px;
      min-width: 108px;
      height: 54px;
      padding: 0 14px;
      color: #1d2740;
      border-radius: 12px;

      .art-svg-icon {
        flex: 0 0 auto;
        font-size: 22px;
        color: var(--el-color-primary);
      }

      span {
        overflow: hidden;
        max-width: 72px;
        font-size: 14px;
        font-weight: 600;
        text-overflow: ellipsis;
        white-space: nowrap;
      }
    }

    .node-main {
      top: 136px;
      left: 134px;
      width: 178px;
      height: 82px;
      padding: 0 18px;
      background: linear-gradient(135deg, rgb(255 255 255 / 92%), rgb(246 249 255 / 82%));
      border-color: rgb(92 131 255 / 22%);

      .node-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        background: rgb(92 131 255 / 10%);
        border-radius: 12px;
      }

      strong,
      span {
        display: block;
        max-width: 78px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
      }

      strong {
        margin-bottom: 5px;
        font-size: 16px;
      }

      span {
        overflow: hidden;
        font-size: 12px;
        color: #7a8499;
        text-overflow: ellipsis;
        white-space: nowrap;
      }
    }

    .node-tenant {
      top: 40px;
      left: 52px;
    }

    .node-app {
      top: 46px;
      right: 28px;
    }

    .node-auth {
      right: 56px;
      bottom: 56px;
    }

    .node-data {
      bottom: 48px;
      left: 32px;
    }

    .metric-card {
      display: flex;
      flex-direction: column;
      gap: 5px;
      width: 128px;
      padding: 12px 14px;
      border-radius: 10px;

      span {
        font-size: 12px;
        color: #7a8499;
      }

      strong {
        overflow: hidden;
        font-size: 14px;
        color: #1d2740;
        text-overflow: ellipsis;
        white-space: nowrap;
      }
    }

    .metric-top {
      top: 6px;
      left: 190px;
    }

    .metric-bottom {
      right: 140px;
      bottom: 0;
    }

    @media only screen and (width <= 1500px) {
      width: 60vw;

      .hero-copy {
        width: 52%;

        h2 {
          font-size: 36px;
        }
      }

      .platform-map {
        right: 4%;
        transform: translateY(-42%) scale(0.9);
      }
    }

    @media only screen and (width <= 1180px) {
      width: auto;
      height: auto;
      padding: 0;
      background: transparent;

      .login-grid,
      .glow,
      .hero-copy,
      .platform-map,
      .logo {
        display: none;
      }
    }
  }

  .dark .login-left-view {
    background:
      radial-gradient(circle at 78% 10%, rgb(92 131 255 / 18%), transparent 28%),
      radial-gradient(circle at 12% 86%, rgb(0 206 209 / 10%), transparent 24%),
      linear-gradient(135deg, #101625 0%, #141b2c 52%, #0f1522 100%);

    .login-grid {
      background-image:
        linear-gradient(rgb(255 255 255 / 5%) 1px, transparent 1px),
        linear-gradient(90deg, rgb(255 255 255 / 5%) 1px, transparent 1px);
    }

    .logo .title,
    .hero-copy h2 {
      color: #f7f9ff;
    }

    .hero-copy p,
    .metric-card span,
    .node-main span {
      color: #9aa7bf;
    }

    .node,
    .metric-card {
      color: #eef3ff;
      background: rgb(21 30 50 / 72%);
      border-color: rgb(255 255 255 / 10%);
      box-shadow: 0 18px 45px rgb(0 0 0 / 18%);
    }

    .metric-card strong,
    .node-main strong {
      color: #f7f9ff;
    }

    .node-main {
      background: linear-gradient(135deg, rgb(25 35 58 / 92%), rgb(22 31 51 / 78%));
    }
  }

  @keyframes fadeIn {
    from {
      opacity: 0;
    }

    to {
      opacity: 1;
    }
  }

  @keyframes slideUp {
    from {
      opacity: 0;
      transform: translateY(18px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }
</style>
