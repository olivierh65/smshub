<?php
use CRM_Smshub_ExtensionUtil as E;

return [
  'name' => 'SmsMessage',
  'table' => 'civicrm_sms_message',
  'class' => 'CRM_Smshub_DAO_SmsMessage',
  'getInfo' => fn() => [
    'title' => E::ts('Sms Message'),
    'title_plural' => E::ts('Sms Messages'),
    'description' => E::ts('FIXME'),
    'log' => TRUE,
  ],
  'getFields' => fn() => [
    'id' => [
      'title' => E::ts('ID'),
      'sql_type' => 'int unsigned',
      'input_type' => 'Number',
      'required' => TRUE,
      'description' => E::ts('Unique SmsMessage ID'),
      'primary_key' => TRUE,
      'auto_increment' => TRUE,
    ],
    'mailing_id' => [
      'title' => E::ts('Mailing ID'),
      'sql_type' => 'int unsigned',
      'input_type' => 'Number',
      'description' => E::ts('Mailing ID'),
    ],
    'message_id' => [
      'title' => E::ts('Message ID'),
      'sql_type' => 'int unsigned',
      'input_type' => 'Number',
      'description' => E::ts('Message ID'),
    ],
    'contact_id' => [
      'title' => E::ts('Contact ID'),
      'sql_type' => 'int unsigned',
      'input_type' => 'Number',
      'description' => E::ts('Contact ID'),
    ],
    'message' => [
      'title' => E::ts('Message'),
      'sql_type' => 'text',
      'input_type' => 'TextArea',
      'required' => TRUE,
      'description' => E::ts('Message to send'),
    ],
    'number' => [
      'title' => E::ts('Number'),
      'sql_type' => 'text',
      'input_type' => 'TextArea',
      'required' => TRUE,
      'description' => E::ts('Phone number'),
    ],
    'is_send' => [
      'title' => E::ts('Is Send'),
      'sql_type' => 'boolean',
      'input_type' => 'CheckBox',
      'description' => E::ts('Already send?'),
      'default' => FALSE,
    ],
    'date_send' => [
      'title' => E::ts('Date Send'),
      'sql_type' => 'datetime',
      'input_type' => 'Select Date',
      'description' => E::ts('When send'),
      'default' => 'null',
    ],
    'is_delivered' => [
      'title' => E::ts('Is Delivered'),
      'sql_type' => 'boolean',
      'input_type' => 'CheckBox',
      'description' => E::ts('Already delivered?'),
      'default' => FALSE,
    ],
    'date_delivered' => [
      'title' => E::ts('Date Delivered'),
      'sql_type' => 'datetime',
      'input_type' => 'Select Date',
      'description' => E::ts('When delivered'),
      'default' => 'null',
    ],
  ],
];
