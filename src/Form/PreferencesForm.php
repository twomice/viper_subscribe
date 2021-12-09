<?php

namespace Drupal\viper_subscribe\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Access\AccessResult;
use Drupal\Core\Session\AccountInterface;

/**
 * Class PreferencesForm.
 */
class PreferencesForm extends FormBase {
/** @var UserDataInterface $userData */
protected $userData;
protected $user;

  function __construct() {
    $this->userData = \Drupal::service('user.data');
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'preferences_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state, AccountInterface $user = NULL) {
    $this->user = $user;

    $form['autosubscribe_my_content'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Auto-subscribe to my content'),
      '#description' => $this->t('When new content is created, automatically subscribe me to that content if I am the author or an additional author.'),
      '#default_value' => $this->userData->get('viper_subscribe', $this->user->id(), 'autosubscribe_my_content'),
    ];
    $form['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Submit'),
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function validateForm(array &$form, FormStateInterface $form_state) {
    foreach ($form_state->getValues() as $key => $value) {
      // @TODO: Validate fields.
    }
    parent::validateForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    // Display result.
    foreach ($form_state->getValues() as $key => $value) {
      $this->userData->set('viper_subscribe', $this->user->id(), $key, $value);
      \Drupal::messenger()->addStatus(t('Preferences saved.'));
    }
  }

  public function access(AccountInterface $user) {
    $currentUser =  \Drupal::currentUser();

    // User with 'administer message subscribe' can edit anyone's preferences.
    if ($currentUser->hasPermission('administer message subscribe')) {
      return AccessResult::allowed();
    }

    // User can edit own preferences.
    if ($user->id() == $currentUser->id()) {
      return AccessResult::allowed();
    }

    // If we're still here, deny access.
    return AccessResult::forbidden();

  }
}
