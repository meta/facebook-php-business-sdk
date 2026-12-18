<?php
 /*
 * Copyright (c) Meta Platforms, Inc. and affiliates.
 * All rights reserved.
 *
 * This source code is licensed under the license found in the
 * LICENSE file in the root directory of this source tree.
 */

namespace FacebookAds\Object;

use FacebookAds\ApiRequest;
use FacebookAds\Cursor;
use FacebookAds\Http\RequestInterface;
use FacebookAds\TypeChecker;
use FacebookAds\Object\Fields\AdCampaignAdsFields;

/**
 * This class is auto-generated.
 *
 * For any issues or feature requests related to this class, please let us know
 * on github and we'll fix in our codegen framework. We'll not be able to accept
 * pull request for this class.
 *
 */

class AdCampaignAds extends AbstractCrudObject {

  /**
   * @return AdCampaignAdsFields
   */
  public static function getFieldsEnum() {
    return AdCampaignAdsFields::getInstance();
  }

  protected static function getReferencedEnums() {
    $ref_enums = array();
    return $ref_enums;
  }


  public function genget(array $fields = array(), array $params = array(), $pending = false) {
    $this->assureId();

    $param_types = array(
      'ad_draft_id' => 'string',
      'after' => 'string',
      'am_call_tags' => 'string',
      'before' => 'string',
      'comparison_time_ranges' => 'string',
      'date_format' => 'string',
      'date_preset' => 'string',
      'effective_status' => 'list<string>',
      'fields' => 'string',
      'filtering' => 'string',
      'include_deleted' => 'string',
      'include_drafts' => 'string',
      'limit' => 'int',
      'offset' => 'string',
      'since' => 'string',
      'sort' => 'list<string>',
      'summary' => 'string',
      'time_range' => 'string',
      'timezone' => 'string',
      'until' => 'string',
      'updated_since' => 'string',
      'use_employee_draft' => 'string',
    );
    $enums = array(
    );

    $request = new ApiRequest(
      $this->api,
      $this->data['id'],
      RequestInterface::METHOD_GET,
      '/ads',
      new AdCampaignAdsGet(),
      'EDGE',
      AdCampaignAdsGet::getFieldsEnum()->getValues(),
      new TypeChecker($param_types, $enums)
    );
    $request->addParams($params);
    $request->addFields($fields);
    return $pending ? $request : $request->execute();
  }

}
