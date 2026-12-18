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

class ProductCatalogDestinationItemGetFields extends AbstractEnum {

  const ADDRESS = 'address';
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
  const DESTINATION_ID = 'destination_id';
  const ENABLED_CAPABILITY_TO_REVIEW_STATUS = 'enabled_capability_to_review_status';
  const ID = 'id';
  const IMAGE_FETCH_STATUS = 'image_fetch_status';
  const IMAGES = 'images';
  const IS_BLACKHOLED = 'is_blackholed';
  const NAME = 'name';
  const OVERRIDE_DETAILS = 'override_details';
  const PRICE = 'price';
  const PRICE_CHANGE = 'price_change';
  const PRODUCT_FEED = 'product_feed';
  const SANITIZED_IMAGES = 'sanitized_images';
  const SANITIZED_PREVIEWS = 'sanitized_previews';
  const TAGS = 'tags';
  const TARGET_RADIUS_IN_KM = 'target_radius_in_km';
  const TYPES = 'types';
  const UNIT_PRICE = 'unit_price';
  const URL = 'url';
  const URL_SHIMMED = 'url_shimmed';
  const VALIDATION_ERRORS = 'validation_errors';
  const VIDEOS_METADATA = 'videos_metadata';
  const VISIBILITY = 'visibility';

  public function getFieldTypes() {
    return array(
      'address' => 'string',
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
      'destination_id' => 'string',
      'enabled_capability_to_review_status' => 'list<object>',
      'id' => 'int',
      'image_fetch_status' => 'ImageFetchStatus',
      'images' => 'list<string>',
      'is_blackholed' => 'bool',
      'name' => 'string',
      'override_details' => 'object',
      'price' => 'string',
      'price_change' => 'string',
      'product_feed' => 'object',
      'sanitized_images' => 'list<string>',
      'sanitized_previews' => 'list<string>',
      'tags' => 'list<string>',
      'target_radius_in_km' => 'float',
      'types' => 'list<string>',
      'unit_price' => 'object',
      'url' => 'string',
      'url_shimmed' => 'string',
      'validation_errors' => 'object',
      'videos_metadata' => 'object',
      'visibility' => 'Visibility',
    );
  }
}
