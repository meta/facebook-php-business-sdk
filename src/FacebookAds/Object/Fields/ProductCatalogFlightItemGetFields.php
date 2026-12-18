<?php
 /*
 * Copyright (c) Meta Platforms, Inc. and affiliates.
 * All rights reserved.
 *
 * This source code is licensed under the license found in the
 * LICENSE file in the root directory of this source tree.
 */

namespace FacebookAds\Object\Fields;

use FacebookAds\Enum\AbstractEnum;

/**
 * This class is auto-generated.
 *
 * For any issues or feature requests related to this class, please let us know
 * on github and we'll fix in our codegen framework. We'll not be able to accept
 * pull request for this class.
 *
 */

class ProductCatalogFlightItemGetFields extends AbstractEnum {

  const APPLINKS = 'applinks';
  const CAPABILITIES = 'capabilities';
  const CAPABILITIES_DISABLED_BY_USER = 'capabilities_disabled_by_user';
  const CAPABILITIES_RENDERING_CATALOG_MANAGER = 'capabilities_rendering_catalog_manager';
  const CATALOG_ITEM_OVERRIDES = 'catalog_item_overrides';
  const CHANNELS_TO_INTEGRITY_STATUS = 'channels_to_integrity_status';
  const CURRENCY = 'currency';
  const CUSTOM_LABEL_0 = 'custom_label_0';
  const CUSTOM_LABEL_1 = 'custom_label_1';
  const CUSTOM_LABEL_2 = 'custom_label_2';
  const CUSTOM_LABEL_3 = 'custom_label_3';
  const CUSTOM_LABEL_4 = 'custom_label_4';
  const CUSTOM_NUMBER_0 = 'custom_number_0';
  const CUSTOM_NUMBER_1 = 'custom_number_1';
  const CUSTOM_NUMBER_2 = 'custom_number_2';
  const CUSTOM_NUMBER_3 = 'custom_number_3';
  const CUSTOM_NUMBER_4 = 'custom_number_4';
  const DEFAULT_COUNTRY = 'default_country';
  const DEFAULT_LANGUAGE_LOCALE = 'default_language_locale';
  const DESCRIPTION = 'description';
  const DESTINATION_AIRPORT = 'destination_airport';
  const DESTINATION_CITY = 'destination_city';
  const ENABLED_CAPABILITY_TO_REVIEW_STATUS = 'enabled_capability_to_review_status';
  const FLIGHT_ID = 'flight_id';
  const ID = 'id';
  const IMAGE_FETCH_STATUS = 'image_fetch_status';
  const IMAGES = 'images';
  const IS_BLACKHOLED = 'is_blackholed';
  const ONEWAY_CURRENCY = 'oneway_currency';
  const ONEWAY_PRICE = 'oneway_price';
  const ORIGIN_AIRPORT = 'origin_airport';
  const ORIGIN_CITY = 'origin_city';
  const OVERRIDE_DETAILS = 'override_details';
  const PRICE = 'price';
  const PRIORITY = 'priority';
  const PRODUCT_FEED = 'product_feed';
  const PRODUCT_PRIORITY_0 = 'product_priority_0';
  const PRODUCT_PRIORITY_1 = 'product_priority_1';
  const PRODUCT_PRIORITY_2 = 'product_priority_2';
  const PRODUCT_PRIORITY_3 = 'product_priority_3';
  const PRODUCT_PRIORITY_4 = 'product_priority_4';
  const SANITIZED_IMAGES = 'sanitized_images';
  const SANITIZED_PREVIEWS = 'sanitized_previews';
  const TAGS = 'tags';
  const UNIT_PRICE = 'unit_price';
  const URL = 'url';
  const URL_SHIMMED = 'url_shimmed';
  const VALIDATION_ERRORS = 'validation_errors';
  const VIDEOS_METADATA = 'videos_metadata';
  const VISIBILITY = 'visibility';

  public function getFieldTypes() {
    return array(
      'applinks' => 'object',
      'capabilities' => 'list<Capabilities>',
      'capabilities_disabled_by_user' => 'list<CapabilitiesDisabledByUser>',
      'capabilities_rendering_catalog_manager' => 'list<CapabilitiesRenderingCatalogManager>',
      'catalog_item_overrides' => 'object',
      'channels_to_integrity_status' => 'object',
      'currency' => 'string',
      'custom_label_0' => 'string',
      'custom_label_1' => 'string',
      'custom_label_2' => 'string',
      'custom_label_3' => 'string',
      'custom_label_4' => 'string',
      'custom_number_0' => 'int',
      'custom_number_1' => 'int',
      'custom_number_2' => 'int',
      'custom_number_3' => 'int',
      'custom_number_4' => 'int',
      'default_country' => 'string',
      'default_language_locale' => 'string',
      'description' => 'string',
      'destination_airport' => 'string',
      'destination_city' => 'string',
      'enabled_capability_to_review_status' => 'list<object>',
      'flight_id' => 'string',
      'id' => 'int',
      'image_fetch_status' => 'ImageFetchStatus',
      'images' => 'list<string>',
      'is_blackholed' => 'bool',
      'oneway_currency' => 'string',
      'oneway_price' => 'string',
      'origin_airport' => 'string',
      'origin_city' => 'string',
      'override_details' => 'object',
      'price' => 'string',
      'priority' => 'int',
      'product_feed' => 'object',
      'product_priority_0' => 'float',
      'product_priority_1' => 'float',
      'product_priority_2' => 'float',
      'product_priority_3' => 'float',
      'product_priority_4' => 'float',
      'sanitized_images' => 'list<string>',
      'sanitized_previews' => 'list<string>',
      'tags' => 'list<string>',
      'unit_price' => 'object',
      'url' => 'string',
      'url_shimmed' => 'string',
      'validation_errors' => 'object',
      'videos_metadata' => 'object',
      'visibility' => 'Visibility',
    );
  }
}
