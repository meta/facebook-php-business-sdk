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
use FacebookAds\Object\Fields\ProductCatalogFlightItemGetFields;
use FacebookAds\Object\Values\ProductCatalogFlightItemGetCapabilitiesDisabledByUserValues;
use FacebookAds\Object\Values\ProductCatalogFlightItemGetCapabilitiesRenderingCatalogManagerValues;
use FacebookAds\Object\Values\ProductCatalogFlightItemGetCapabilitiesValues;
use FacebookAds\Object\Values\ProductCatalogFlightItemGetDisplayFormatValues;
use FacebookAds\Object\Values\ProductCatalogFlightItemGetImageFetchStatusValues;
use FacebookAds\Object\Values\ProductCatalogFlightItemGetVisibilityValues;

/**
 * This class is auto-generated.
 *
 * For any issues or feature requests related to this class, please let us know
 * on github and we'll fix in our codegen framework. We'll not be able to accept
 * pull request for this class.
 *
 */

class ProductCatalogFlightItemGet extends AbstractCrudObject {

  /**
   * @return ProductCatalogFlightItemGetFields
   */
  public static function getFieldsEnum() {
    return ProductCatalogFlightItemGetFields::getInstance();
  }

  protected static function getReferencedEnums() {
    $ref_enums = array();
    $ref_enums['Capabilities'] = ProductCatalogFlightItemGetCapabilitiesValues::getInstance()->getValues();
    $ref_enums['CapabilitiesDisabledByUser'] = ProductCatalogFlightItemGetCapabilitiesDisabledByUserValues::getInstance()->getValues();
    $ref_enums['CapabilitiesRenderingCatalogManager'] = ProductCatalogFlightItemGetCapabilitiesRenderingCatalogManagerValues::getInstance()->getValues();
    $ref_enums['DisplayFormat'] = ProductCatalogFlightItemGetDisplayFormatValues::getInstance()->getValues();
    $ref_enums['ImageFetchStatus'] = ProductCatalogFlightItemGetImageFetchStatusValues::getInstance()->getValues();
    $ref_enums['Visibility'] = ProductCatalogFlightItemGetVisibilityValues::getInstance()->getValues();
    return $ref_enums;
  }


}
