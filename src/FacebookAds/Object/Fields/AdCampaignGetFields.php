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

class AdCampaignGetFields extends AbstractEnum {

  const ACCOUNT_ID = 'account_id';
  const ACTIVITIES = 'activities';
  const AD_SET_GOAL = 'ad_set_goal';
  const ADLABELS = 'adlabels';
  const ADSET_SCHEDULE = 'adset_schedule';
  const ANCHOR_EVENT_ATTRIBUTION_WINDOW_DAYS = 'anchor_event_attribution_window_days';
  const ASSET_FEED_ID = 'asset_feed_id';
  const ATTRIBUTION_COUNT_TYPE = 'attribution_count_type';
  const ATTRIBUTION_SPEC = 'attribution_spec';
  const AUTOMATIC_MANUAL_STATE = 'automatic_manual_state';
  const BID_ADJUSTMENTS = 'bid_adjustments';
  const BID_AMOUNT = 'bid_amount';
  const BID_CONSTRAINTS = 'bid_constraints';
  const BID_INFO = 'bid_info';
  const BID_SCHEDULES = 'bid_schedules';
  const BID_STRATEGY = 'bid_strategy';
  const BILLING_EVENT = 'billing_event';
  const BRAND_SAFETY_CONFIG = 'brand_safety_config';
  const BUDGET_REMAINING = 'budget_remaining';
  const CAMPAIGN = 'campaign';
  const CAMPAIGN_ACTIONS = 'campaign_actions';
  const CAMPAIGN_ACTIVE_TIME = 'campaign_active_time';
  const CAMPAIGN_ATTRIBUTION = 'campaign_attribution';
  const CAMPAIGN_GOAL = 'campaign_goal';
  const CAMPAIGN_ID = 'campaign_id';
  const CONFIGURED_STATUS = 'configured_status';
  const CONTEXTUAL_BUNDLING_SPEC = 'contextual_bundling_spec';
  const CONVERSION_PIXEL_ID = 'conversion_pixel_id';
  const CREATED_TIME = 'created_time';
  const CREATIVE_SEQUENCE = 'creative_sequence';
  const CREATIVE_SEQUENCE_REPETITION_PATTERN = 'creative_sequence_repetition_pattern';
  const DAILY_BUDGET = 'daily_budget';
  const DAILY_MIN_SPEND_TARGET = 'daily_min_spend_target';
  const DAILY_SPEND_CAP = 'daily_spend_cap';
  const DELIVERY_ESTIMATE = 'delivery_estimate';
  const DESTINATION_TYPE = 'destination_type';
  const DSA_BENEFICIARY = 'dsa_beneficiary';
  const DSA_PAYOR = 'dsa_payor';
  const EFFECTIVE_STATUS = 'effective_status';
  const END_TIME = 'end_time';
  const EXISTING_CUSTOMER_BUDGET_PERCENTAGE = 'existing_customer_budget_percentage';
  const FREQUENCY_CONTROL_SPECS = 'frequency_control_specs';
  const HAS_ACTIVE_ACO_AUTOFLOW_AD = 'has_active_aco_autoflow_ad';
  const HAS_ACTIVE_DA_ACO_AD = 'has_active_da_aco_ad';
  const HAS_BID_SCHEDULES_ENABLED = 'has_bid_schedules_enabled';
  const ID = 'id';
  const INSTAGRAM_USER_ID = 'instagram_user_id';
  const IS_AUTOBID = 'is_autobid';
  const IS_AVERAGE_PRICE_PACING = 'is_average_price_pacing';
  const IS_BA_SKIP_DELAYED_ELIGIBLE = 'is_ba_skip_delayed_eligible';
  const IS_BUDGET_SCHEDULE_ENABLED = 'is_budget_schedule_enabled';
  const IS_DC_FOLLOW_OPTIMIZED = 'is_dc_follow_optimized';
  const IS_DYNAMIC_CREATIVE = 'is_dynamic_creative';
  const IS_DYNAMIC_CREATIVE_FORMAT_AUTOMATION = 'is_dynamic_creative_format_automation';
  const IS_DYNAMIC_CREATIVE_OPTIMIZATION = 'is_dynamic_creative_optimization';
  const IS_INCREMENTAL_ATTRIBUTION_ENABLED = 'is_incremental_attribution_enabled';
  const IS_ORGANIC_AD_JOINT_OPTIMIZED = 'is_organic_ad_joint_optimized';
  const IS_SEQUENCED_CONVERSION_CREATION = 'is_sequenced_conversion_creation';
  const ISSUES_INFO = 'issues_info';
  const LEARNING_STAGE_INFO = 'learning_stage_info';
  const LIFETIME_BUDGET = 'lifetime_budget';
  const LIFETIME_IMPS = 'lifetime_imps';
  const LIFETIME_MIN_SPEND_TARGET = 'lifetime_min_spend_target';
  const LIFETIME_SPEND_CAP = 'lifetime_spend_cap';
  const LIFETIME_TARGET_SPEND = 'lifetime_target_spend';
  const LIVE_VIDEO_AD_CAMPAIGN_CONFIG = 'live_video_ad_campaign_config';
  const MAX_BUDGET_SPEND_PERCENTAGE = 'max_budget_spend_percentage';
  const MIN_BUDGET_SPEND_PERCENTAGE = 'min_budget_spend_percentage';
  const MINIMUM_BUDGET_REQUIRED = 'minimum_budget_required';
  const MULTI_EVENT_CONVERSION_ATTRIBUTION_WINDOW_SECONDS = 'multi_event_conversion_attribution_window_seconds';
  const MULTI_OPTIMIZATION_GOAL_WEIGHT = 'multi_optimization_goal_weight';
  const NAME = 'name';
  const NEKO_HAS_MIXED_PROMOTED_OBJECTS = 'neko_has_mixed_promoted_objects';
  const NEKO_PROMOTED_OBJECT_ID = 'neko_promoted_object_id';
  const NEKO_PROMOTED_OBJECT_URL = 'neko_promoted_object_url';
  const OPTIMIZATION_GOAL = 'optimization_goal';
  const OPTIMIZATION_PATH = 'optimization_path';
  const OPTIMIZATION_SUB_EVENT = 'optimization_sub_event';
  const PACING_TYPE = 'pacing_type';
  const PLACEMENT_SOFT_OPT_OUT = 'placement_soft_opt_out';
  const PRODUCT_DELIVERY_PREFERENCE = 'product_delivery_preference';
  const PROMOTED_OBJECT = 'promoted_object';
  const RECOMMENDATIONS = 'recommendations';
  const RECURRING_BUDGET_SEMANTICS = 'recurring_budget_semantics';
  const REGIONAL_REGULATED_CATEGORIES = 'regional_regulated_categories';
  const REGIONAL_REGULATION_IDENTITIES = 'regional_regulation_identities';
  const REVIEW_FEEDBACK = 'review_feedback';
  const RF_PREDICTION_ID = 'rf_prediction_id';
  const SOURCE_ADSET_ID = 'source_adset_id';
  const SPECIAL_AD_CATEGORIES = 'special_ad_categories';
  const START_TIME = 'start_time';
  const STATUS = 'status';
  const TARGETING = 'targeting';
  const TARGETING_OPTIMIZATION_TYPES = 'targeting_optimization_types';
  const TARGETINGSENTENCELINES = 'targetingsentencelines';
  const TIME_BASED_AD_ROTATION_ID_BLOCKS = 'time_based_ad_rotation_id_blocks';
  const TIME_BASED_AD_ROTATION_INTERVALS = 'time_based_ad_rotation_intervals';
  const TOP_OBSERVATIONS = 'top_observations';
  const UPDATED_TIME = 'updated_time';
  const USE_NEW_APP_CLICK = 'use_new_app_click';
  const USE_UPSTREAM_EVENT = 'use_upstream_event';
  const VALUE_RULE_SET_ID = 'value_rule_set_id';
  const VALUE_RULES_APPLIED = 'value_rules_applied';

  public function getFieldTypes() {
    return array(
      'account_id' => 'int',
      'activities' => 'object',
      'ad_set_goal' => 'object',
      'adlabels' => 'list<object>',
      'adset_schedule' => 'list<object>',
      'anchor_event_attribution_window_days' => 'int',
      'asset_feed_id' => 'int',
      'attribution_count_type' => 'string',
      'attribution_spec' => 'list<object>',
      'automatic_manual_state' => 'string',
      'bid_adjustments' => 'object',
      'bid_amount' => 'int',
      'bid_constraints' => 'object',
      'bid_info' => 'map<int, int>',
      'bid_schedules' => 'list<object>',
      'bid_strategy' => 'string',
      'billing_event' => 'string',
      'brand_safety_config' => 'object',
      'budget_remaining' => 'string',
      'campaign' => 'object',
      'campaign_actions' => 'object',
      'campaign_active_time' => 'string',
      'campaign_attribution' => 'string',
      'campaign_goal' => 'object',
      'campaign_id' => 'int',
      'configured_status' => 'string',
      'contextual_bundling_spec' => 'object',
      'conversion_pixel_id' => 'int',
      'created_time' => 'mixed',
      'creative_sequence' => 'list<string>',
      'creative_sequence_repetition_pattern' => 'string',
      'daily_budget' => 'string',
      'daily_min_spend_target' => 'string',
      'daily_spend_cap' => 'string',
      'delivery_estimate' => 'object',
      'destination_type' => 'string',
      'dsa_beneficiary' => 'string',
      'dsa_payor' => 'string',
      'effective_status' => 'string',
      'end_time' => 'mixed',
      'existing_customer_budget_percentage' => 'int',
      'frequency_control_specs' => 'list<object>',
      'has_active_aco_autoflow_ad' => 'bool',
      'has_active_da_aco_ad' => 'bool',
      'has_bid_schedules_enabled' => 'bool',
      'id' => 'int',
      'instagram_user_id' => 'int',
      'is_autobid' => 'bool',
      'is_average_price_pacing' => 'bool',
      'is_ba_skip_delayed_eligible' => 'bool',
      'is_budget_schedule_enabled' => 'bool',
      'is_dc_follow_optimized' => 'bool',
      'is_dynamic_creative' => 'bool',
      'is_dynamic_creative_format_automation' => 'bool',
      'is_dynamic_creative_optimization' => 'bool',
      'is_incremental_attribution_enabled' => 'bool',
      'is_organic_ad_joint_optimized' => 'bool',
      'is_sequenced_conversion_creation' => 'bool',
      'issues_info' => 'list<object>',
      'learning_stage_info' => 'object',
      'lifetime_budget' => 'string',
      'lifetime_imps' => 'int',
      'lifetime_min_spend_target' => 'string',
      'lifetime_spend_cap' => 'string',
      'lifetime_target_spend' => 'object',
      'live_video_ad_campaign_config' => 'object',
      'max_budget_spend_percentage' => 'string',
      'min_budget_spend_percentage' => 'string',
      'minimum_budget_required' => 'int',
      'multi_event_conversion_attribution_window_seconds' => 'int',
      'multi_optimization_goal_weight' => 'string',
      'name' => 'string',
      'neko_has_mixed_promoted_objects' => 'bool',
      'neko_promoted_object_id' => 'int',
      'neko_promoted_object_url' => 'string',
      'optimization_goal' => 'string',
      'optimization_path' => 'list<object>',
      'optimization_sub_event' => 'string',
      'pacing_type' => 'list<string>',
      'placement_soft_opt_out' => 'object',
      'product_delivery_preference' => 'object',
      'promoted_object' => 'object',
      'recommendations' => 'list<object>',
      'recurring_budget_semantics' => 'bool',
      'regional_regulated_categories' => 'list<string>',
      'regional_regulation_identities' => 'object',
      'review_feedback' => 'string',
      'rf_prediction_id' => 'string',
      'source_adset_id' => 'string',
      'special_ad_categories' => 'list<string>',
      'start_time' => 'mixed',
      'status' => 'string',
      'targeting' => 'object',
      'targeting_optimization_types' => 'list<object>',
      'targetingsentencelines' => 'object',
      'time_based_ad_rotation_id_blocks' => 'list<list<int>>',
      'time_based_ad_rotation_intervals' => 'list<int>',
      'top_observations' => 'list<string>',
      'updated_time' => 'mixed',
      'use_new_app_click' => 'bool',
      'use_upstream_event' => 'bool',
      'value_rule_set_id' => 'int',
      'value_rules_applied' => 'bool',
    );
  }
}
