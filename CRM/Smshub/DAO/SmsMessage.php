<?php

/**
 * DAOs provide an OOP-style facade for reading and writing database records.
 *
 * DAOs are a primary source for metadata in older versions of CiviCRM (<5.74)
 * and are required for some subsystems (such as APIv3).
 *
 * This stub provides compatibility. It is not intended to be modified in a
 * substantive way. Property annotations may be added, but are not required.
 * @property string $id
 * @property string $mailing_id
 * @property string $message_id
 * @property string $contact_id
 * @property string $message
 * @property string $number
 * @property bool|string $is_send
 * @property string $date_send
 * @property bool|string $is_delivered
 * @property string $date_delivered
 */
class CRM_Smshub_DAO_SmsMessage extends CRM_Smshub_DAO_Base {

  /**
   * Required by older versions of CiviCRM (<5.74).
   * @var string
   */
  public static $_tableName = 'civicrm_sms_message';

}
