<?php

use BcTurnstile\Utility\TurnstileUtil;

/**
 * 設定 フォーム
 *
 * @var \BcTurnstile\Model\Entity\TurnstileConfigs $BcTurnstileConfigs
 */

$this->BcAdmin->setTitle(__d('baser_core', 'Cloudflare Turnstile設定'));

?>

<h2 class="bca-main__heading" data-bca-heading-size="lg">
  キー設定
</h2>
<?php echo $this->BcAdminForm->create($BcTurnstileConfigs); ?>

<table class="form-table bca-form-table section" data-bca-table-type="type2">
  <tr>
    <th class="col-head bca-form-table__label">
      <?php echo $this->BcAdminForm->label('site_key', __d('baser_core', 'サイトキー')) ?>
    </th>
    <td class="col-input bca-form-table__input">
      <?php echo $this->BcAdminForm->control('site_key', [
        'type' => 'text',
        'size' => 100,
        'maxlength' => 255,
        'autofocus' => true,
        'class' => 'bca-textbox__input',
      ]) ?>
      <?php echo $this->BcAdminForm->error('site_key') ?>
    </td>
  </tr>
  <tr>
    <th class="col-head bca-form-table__label">
      <?php echo $this->BcAdminForm->label('secret_key', __d('baser_core', 'シークレットキー')) ?>
    </th>
    <td class="col-input bca-form-table__input">
      <?php echo $this->BcAdminForm->control('secret_key', [
        'type' => 'text',
        'size' => 100,
        'maxlength' => 255,
        'autofocus' => true,
        'class' => 'bca-textbox__input',
      ]) ?>
      <?php echo $this->BcAdminForm->error('secret_key') ?>
      <p class="info">
      <ol>
        <li>Cloudflare Turnstileの管理画面より事前にキーを発行してください。</li>
      </ol>
      </p>
    </td>
  </tr>
  <tr>
    <th class="col-head bca-form-table__label">
      <?php echo $this->BcAdminForm->label('target_form', __d('baser_core', '対象フォーム')) ?>
    </th>
    <td class="col-input bca-form-table__input">
      <?php
      echo $this->BcAdminForm->control('target_form', [
        'type' => 'multiCheckbox',
        'options' => TurnstileUtil::getPublishForm(),
        'value' => explode(',', $BcTurnstileConfigs->target_form),
      ]) ?>
      <?php echo $this->BcAdminForm->error('target_form') ?>
    </td>
  </tr>
  <?php echo $this->BcAdminForm->dispatchAfterForm() ?>
</table>

<div class="bca-actions">
  <?php echo $this->BcAdminForm->button(
    __d('baser_core', '保存'),
    [
      'type' => 'submit',
      'id' => 'BtnSave',
      'div' => false,
      'class' => 'button bca-btn',
      'data-bca-btn-type' => 'save',
      'data-bca-btn-size' => 'lg',
      'data-bca-btn-width' => 'lg',
    ]
  ) ?>
</div>

<?php echo $this->BcAdminForm->end() ?>