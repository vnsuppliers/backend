<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogsController;
use App\Http\Controllers\RolesController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\OurTeamController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ManageVendorActivity;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ViewOrdersController;
use App\Http\Controllers\OurServicesController;
use App\Http\Controllers\SeoMetaDataController;
use App\Http\Controllers\SiteSettingController;
use App\Http\Controllers\ProductPolicyController;
use App\Http\Controllers\UserHelpCenterController;
use App\Http\Controllers\UserSupportCenterController;
use App\Http\Controllers\WebsiteAppearanceController;
use App\Http\Controllers\SellerSupportCenterController;
use App\Http\Controllers\AssignRolePermissionController;
use App\Http\Controllers\ManageLoggingActivityController;
use App\Http\Controllers\ViewPaymentsComissionController;
use App\Http\Controllers\ManageSellerHelpCenterController;



// manage staff activity.
Route::get('manage_staff_activity', [ManageLoggingActivityController::class, 'manage_staff_activity']);

// manage seller activity endpoints.
Route::get('manage_vendor_registrations', [ManageVendorActivity::class, 'manage_vendor_registrations']);
Route::get('manage_vendor_product_activity', [ManageVendorActivity::class, 'manage_vendor_product_activity']);
Route::get('vendor_sales_performance', [ManageVendorActivity::class, 'vendor_sales_performance']);
Route::get('vendor-sales/{id}', [ManageVendorActivity::class, 'vendor_sales_view']);
Route::get('vendor_violation_logs', [ManageVendorActivity::class, 'vendor_violation_logs']);
Route::get('vendor_product_approval', [ManageVendorActivity::class, 'vendor_product_approval']);
Route::get('view_category_based_products/{seller_id}', [ManageVendorActivity::class, 'view_category_based_products']);
Route::get('view_category_products/{seller_id}/{category_id}/{status}', [ManageVendorActivity::class, 'view_category_products']);
Route::post('update_product_status', [ManageVendorActivity::class, 'update_product_status'])->name('update_product_status');
Route::get('show_product_modal_to_reject/{id}', [ManageVendorActivity::class, 'show_product_modal_to_reject']);
Route::post('reject_product', [ManageVendorActivity::class, 'reject_product']);
Route::get('get_product_images/{id}', [ManageVendorActivity::class, 'getImages']);


// Manage product policies.
Route::get('product_policies', [ProductPolicyController::class, 'product_policies']);
Route::post('store_product_policy', [ProductPolicyController::class, 'store_product_policy']);
Route::get('show_edit_product_policy_modal/{id}', [ProductPolicyController::class, 'show_edit_product_policy_modal']);
Route::get('show_policy_delete_modal/{id}', [ProductPolicyController::class, 'show_policy_delete_modal']);
Route::post('/toggle-policy-visibility', [ProductPolicyController::class, 'toggleVisibility']);
Route::post('delete_policy', [ProductPolicyController::class, 'delete_policy']);


// View users all orders.
Route::get('manage_users_orders', [ViewOrdersController::class, 'manage_users_orders']);
Route::get('orders/user/{email}/{seller}', [ViewOrdersController::class, 'view_users_orders_by_user']);



// View all orders.
Route::get('manage_vendor_orders', [ViewOrdersController::class, 'manage_vendor_orders']);
Route::get('orders/vendor/{email}', [ViewOrdersController::class, 'view_vendor_orders_by_email']);

// orders return.
Route::get('purchase-returns', [ViewOrdersController::class, 'purchase_returns']);

// view payments & comissions.
Route::get('payments', [ViewPaymentsComissionController::class, 'payments']);


// category endpoints.
Route::get('category_list', [CategoryController::class, 'category_list']);
Route::post('store_category', [CategoryController::class, 'saveCategory']);
Route::get('show_edit_category_modal/{id}', [CategoryController::class, 'show_edit_category_modal']);
Route::get('view_category/{id}', [CategoryController::class, 'view_category']);
Route::post('remove_catgory_image/{id}', [CategoryController::class, 'remove_catgory_image']);
Route::post('delete-category', [CategoryController::class, 'delete_category']);
Route::post('change_category_status/{id}', [CategoryController::class, 'change_category_status']);


// products endpoints.
Route::get('products_list', [ProductController::class, 'products_list']);
Route::post('store_product', [ProductController::class, 'store_product']);
Route::get('view_product_modal/{id}', [ProductController::class, 'view_product_modal']);
Route::get('show_product_edit_modal/{id}', [ProductController::class, 'show_product_edit_modal']);
Route::post('/remove_product_thumbnail/{id}', [ProductController::class, 'remove_product_thumbnail']);
Route::post('/remove_product_image/{id}', [ProductController::class, 'remove_product_image']);
Route::post('delete-product', [ProductController::class, 'delete_product']);
Route::post('change_product_status/{id}', [ProductController::class, 'change_product_status']);
Route::post('remove_product_video/{id}', [ProductController::class, 'remove_product_video']);



// Roles endpoints.
Route::get('manage_roles', [RolesController::class, 'index']);
Route::post('add_role', [RolesController::class, 'add_role']);
Route::get('show_role_edit_modal/{id}', [RolesController::class, 'show_role_edit_modal']);
Route::get('show_delete_role_modal/{id}', [RolesController::class, 'show_delete_role_modal']);
Route::post('delete_role', [RolesController::class, 'delete_role']);
Route::post('role_status_change/{id}', [RolesController::class, 'role_status_change']);

// permission endpoints
Route::get('manage_permissions', [PermissionController::class, 'manage_permissions']);
Route::get('show_permission_edit_modal/{id}', [PermissionController::class, 'show_permission_edit_modal']);
Route::get('show_delete_modal/{id}', [PermissionController::class, 'show_delete_modal']);
Route::post('delete_permission', [PermissionController::class, 'delete_permission']);
Route::post('permission_status_change/{id}', [PermissionController::class, 'permission_status_change']);
Route::post('permission_store', [PermissionController::class, 'permission_store']);


Route::post('asign_permission_store', [AssignRolePermissionController::class, 'asign_permission_store']);
Route::get('assign_permissions', [AssignRolePermissionController::class, 'assign_permissions']);
Route::get('show_asign_permission_modal/{id}', [AssignRolePermissionController::class, 'show_asign_permission_modal']);


// site setting endpoints.
Route::get('manage_sections', [SiteSettingController::class, 'manage_sections']);
Route::post('store_section', [SiteSettingController::class, 'store_section']);
Route::get('show_section_edit_modal/{id}', [SiteSettingController::class, 'show_section_edit_modal']);
Route::get('show_section_delete_modal/{id}', [SiteSettingController::class, 'show_section_delete_modal']);
Route::post('section_delete', [SiteSettingController::class, 'section_delete']);
Route::post('page_status_change/{id}', [SiteSettingController::class, 'page_status_change']);

// Website apperance endpoints.
Route::get('webiste_apperance', [WebsiteAppearanceController::class, 'webiste_apperance']);
Route::post('store_website_appreance', [WebsiteAppearanceController::class, 'store_website_appreance']);
Route::post('delete_website_logo/{id}', [WebsiteAppearanceController::class, 'delete_website_logo']);
Route::post('delete_favicon_icon/{id}', [WebsiteAppearanceController::class, 'delete_favicon_icon']);


// Manager seo meta data endpoints.
Route::get('manage_seo_meta_data', [SeoMetaDataController::class, 'manage_seo_meta_data']);
Route::post('store_seo_meta_data', [SeoMetaDataController::class, 'store_seo_meta_data']);
Route::get('show_edit_seo_meta_data_modal/{id}', [SeoMetaDataController::class, 'show_edit_seo_meta_data_modal']);
Route::get('show_delete_seo_meta_data_modal/{id}', [SeoMetaDataController::class, 'show_delete_seo_meta_data_modal']);
Route::post('delete_seo_meta', [SeoMetaDataController::class, 'delete_seo_meta']);

// our services.
Route::get('manage_our_services', [OurServicesController::class, 'our_services']);
Route::post('store_service', [OurServicesController::class, 'store_service']);
Route::get('show_edit_service_data_modal/{id}', [OurServicesController::class, 'show_edit_service_data_modal']);
Route::get('show_delete_service_data_modal/{id}', [OurServicesController::class, 'show_delete_service_data_modal']);
Route::post('delete_service', [OurServicesController::class, 'delete_service']);
Route::post('toggle_service_status', [OurServicesController::class ,'toggle_service_status']);


// slider endpoints.
Route::get('manage_sliders', [SliderController::class, 'index']);
Route::post('store_slider', [SliderController::class, 'store_slider']);
Route::get('show_edit_slider_data_modal/{id}', [SliderController::class, 'show_edit_slider_data_modal']);
Route::post('remove_slider_image', [SliderController::class, 'remove_slider_image']);
Route::get('show_delete_slider_data_modal/{id}', [SliderController::class, 'show_delete_slider_data_modal']);
Route::post('delete_slider', [SliderController::class, 'delete_slider']);
Route::post('toggle_slider_status', [SliderController::class ,'toggle_slider_status']);



// About us endpoints.
Route::get('manage_about_us', [AboutUsController::class, 'index']);
Route::post('store_about_us', [AboutUsController::class, 'store_about_us']);
Route::get('show_about_us_edit_modal/{id}', [AboutUsController::class, 'show_about_us_edit_modal']);
Route::get('show_about_us_delete_modal/{id}', [AboutUsController::class, 'show_about_us_delete_modal']);
Route::post('delete_about_us', [AboutUsController::class, 'delete_about_us']);
Route::post('toggle_about_us_status', [AboutUsController::class, 'toggle_about_us_status']);


// Out team endpoint.
Route::get('manage_our_team', [OurTeamController::class, 'index']);
Route::post('store_our_team', [OurTeamController::class, 'store_our_team']);
Route::get('show_our_team_edit_modal/{id}', [OurTeamController::class,'show_our_team_edit_modal']);
Route::post('remove_team_profile', [OurTeamController::class,'remove_team_profile']);
Route::get('show_our_team_delete_modal/{id}', [OurTeamController::class, 'show_our_team_delete_modal']);
Route::post('delete_about_us', [OurTeamController::class, 'delete_about_us']);
Route::post('toggle_our_team_status', [OurTeamController::class, 'toggle_our_team_status']);


// user home page endpoints
Route::get('manage_blogs', [BlogsController::class, 'index']);
Route::post('store_blogs', [BlogsController::class, 'store_blogs']);
Route::get('show_edit_blog_modal/{id}', [BlogsController::class, 'show_edit_blog_modal']);
Route::post('remove_blog_image', [BlogsController::class, 'remove_blog_image']);
Route::get('show_delete_blog_modal/{id}', [BlogsController::class, 'show_delete_blog_modal']);
Route::post('delete_blog', [BlogsController::class, 'delete_blog']);
Route::post('toggle_blog_status', [BlogsController::class, 'toggle_blog_status']);


// Manage seller help center endpoints.
Route::get('manage_seller_help_center', [ManageSellerHelpCenterController::class, 'seller_help_center']);
Route::get('manage_seller_help_center/seller_help/{id}',[ManageSellerHelpCenterController::class, 'seller_help']);
Route::get('show_seller_help_modal/{id}', [ManageSellerHelpCenterController::class, 'show_seller_help_modal']);
Route::get('view-help-center-modal/{id}', [ManageSellerHelpCenterController::class, 'view_help_modal']);
Route::post('seller-help/resolve', [ManageSellerHelpCenterController::class, 'resolution_note']);


// Manage seller support center endpoints.
Route::get('manage_seller_support_center', [SellerSupportCenterController::class, 'manage_seller_support_center']);
Route::get('manage_seller_support_center/seller_support/{id}',[SellerSupportCenterController::class, 'seller_support']);
Route::get('view_seller_support_modal/{id}', [SellerSupportCenterController::class, 'view_seller_support_modal']);
Route::get('edit_seller_support_modal/{id}', [SellerSupportCenterController::class, 'edit_seller_support_modal']);
Route::post('seller-support/resolve', [SellerSupportCenterController::class, 'support_resolution_note']);
Route::get('view_seller_support_attachement/{id}', [SellerSupportCenterController::class ,'view_seller_support_attachement']);


// Manage user help center endpoints.
Route::get('manage_user_help_center', [UserHelpCenterController::class, 'manage_user_help_center']);
Route::get('user_help_center/user_help/{id}', [UserHelpCenterController::class, 'user_help_center']);
Route::get('show_user_help_center_modal/{id}', [UserHelpCenterController::class, 'show_user_help_center_modal']);
Route::get('view_user_help_center_modal/{id}', [UserHelpCenterController::class, 'view_user_help_center_modal']);
Route::post('user_help/resolve', [UserHelpCenterController::class, 'user_resolution_note']);


// Manage user support center endpoints.
Route::get('manage_user_support_center', [UserSupportCenterController::class, 'manage_user_support_center']);
Route::get('manage_user_support_center/user_support/{id}', [UserSupportCenterController::class, 'user_support']);
Route::get('edit_user_support_modal/{id}', [UserSupportCenterController::class, 'show_user_support_modal']);
Route::get('view_user_support_modal/{id}', [UserSupportCenterController::class, 'view_user_support_modal']);
Route::get('view_user_support_attachement/{id}', [SellerSupportCenterController::class ,'view_user_support_attachement']);
Route::post('user-support/resolve', [UserSupportCenterController::class, 'user_support_resolution_note']);

