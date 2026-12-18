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
use FacebookAds\Object\Fields\ProductCatalogDestinationItemGetFields;
use FacebookAds\Object\Values\ProductCatalogDestinationItemGetCapabilitiesDisabledByUserValues;
use FacebookAds\Object\Values\ProductCatalogDestinationItemGetCapabilitiesRenderingCatalogManagerValues;
use FacebookAds\Object\Values\ProductCatalogDestinationItemGetCapabilitiesValues;
use FacebookAds\Object\Values\ProductCatalogDestinationItemGetDisplayFormatValues;
use FacebookAds\Object\Values\ProductCatalogDestinationItemGetImageFetchStatusValues;
use FacebookAds\Object\Values\ProductCatalogDestinationItemGetVisibilityValues;

/**
 * This class is auto-generated.
 *
 * For any issues or feature requests related to this class, please let us know
 * on github and we'll fix in our codegen framework. We'll not be able to accept
 * pull request for this class.
 *
 */

class ProductCatalogDestinationItemGet extends AbstractCrudObject {

  /**
   * @return ProductCatalogDestinationItemGetFields
   */
  public static function getFieldsEnum() {
    return ProductCatalogDestinationItemGetFields::getInstance();
  }

  protected static function getReferencedEnums() {
    $ref_enums = array();
    $ref_enums['Capabilities'] = ProductCatalogDestinationItemGetCapabilitiesValues::getInstance()->getValues();
    $ref_enums['CapabilitiesDisabledByUser'] = ProductCatalogDestinationItemGetCapabilitiesDisabledByUserValues::getInstance()->getValues();
    $ref_enums['CapabilitiesRenderingCatalogManager'] = ProductCatalogDestinationItemGetCapabilitiesRenderingCatalogManagerValues::getInstance()->getValues();
    $ref_enums['DisplayFormat'] = ProductCatalogDestinationItemGetDisplayFormatValues::getInstance()->getValues();
    $ref_enums['ImageFetchStatus'] = ProductCatalogDestinationItemGetImageFetchStatusValues::getInstance()->getValues();
    $ref_enums['Visibility'] = ProductCatalogDestinationItemGetVisibilityValues::getInstance()->getValues();
    return $ref_enums;
  }


}
