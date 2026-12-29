<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Eiam\V20211201;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ActivateCloudAccountPrivilegeRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ActivateCloudAccountPrivilegeResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\AddApplicationAccountToUserRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\AddApplicationAccountToUserResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\AddApplicationToAuthorizationRuleRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\AddApplicationToAuthorizationRuleResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\AddCustomPrivacyPoliciesToBrandRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\AddCustomPrivacyPoliciesToBrandResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\AddGroupToAuthorizationRuleRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\AddGroupToAuthorizationRuleResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\AddUsersToGroupRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\AddUsersToGroupResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\AddUserToAuthorizationRuleRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\AddUserToAuthorizationRuleResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\AddUserToOrganizationalUnitsRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\AddUserToOrganizationalUnitsResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\AuthorizeApplicationToGroupsRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\AuthorizeApplicationToGroupsResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\AuthorizeApplicationToOrganizationalUnitsRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\AuthorizeApplicationToOrganizationalUnitsResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\AuthorizeApplicationToUsersRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\AuthorizeApplicationToUsersResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\AuthorizeResourceServerScopesToClientRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\AuthorizeResourceServerScopesToClientResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\AuthorizeResourceServerScopesToGroupRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\AuthorizeResourceServerScopesToGroupResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\AuthorizeResourceServerScopesToOrganizationalUnitRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\AuthorizeResourceServerScopesToOrganizationalUnitResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\AuthorizeResourceServerScopesToUserRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\AuthorizeResourceServerScopesToUserResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\AuthorizeResourceServerToClientRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\AuthorizeResourceServerToClientResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\BindUserAuthnSourceMappingRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\BindUserAuthnSourceMappingResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CheckApplicationProvisioningUserPrimaryOrganizationalUnitRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CheckApplicationProvisioningUserPrimaryOrganizationalUnitResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CheckInstanceForDeleteRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CheckInstanceForDeleteResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CheckInstanceModuleStatusRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CheckInstanceModuleStatusResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateApplicationClientSecretRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateApplicationClientSecretResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateApplicationFederatedCredentialRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateApplicationFederatedCredentialResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateApplicationRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateApplicationResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateApplicationRoleRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateApplicationRoleResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateApplicationTokenRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateApplicationTokenResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateAuthorizationResourceRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateAuthorizationResourceResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateAuthorizationRuleRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateAuthorizationRuleResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateBrandRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateBrandResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateClientPublicKeyRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateClientPublicKeyResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateCloudAccountRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateCloudAccountResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateCloudAccountRoleRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateCloudAccountRoleResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateCloudPermissionTemplateRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateCloudPermissionTemplateResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateConditionalAccessPolicyRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateConditionalAccessPolicyResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateCredentialProviderRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateCredentialProviderResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateCredentialRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateCredentialResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateCustomFieldRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateCustomFieldResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateCustomPrivacyPolicyRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateCustomPrivacyPolicyResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateDomainProxyTokenRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateDomainProxyTokenResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateDomainRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateDomainResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateFederatedCredentialProviderRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateFederatedCredentialProviderResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateGroupRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateGroupResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateIdentityProviderRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateIdentityProviderResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateIdentityProviderStatusCheckJobRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateIdentityProviderStatusCheckJobResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateInstanceRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateInstanceResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateInstanceTrialLicenseRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateInstanceTrialLicenseResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateNetworkAccessEndpointRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateNetworkAccessEndpointResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateNetworkZoneRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateNetworkZoneResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateOrganizationalUnitRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateOrganizationalUnitResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateResourceServerScopeRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateResourceServerScopeResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateTrustedOriginRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateTrustedOriginResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateUserRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\CreateUserResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeactivateCloudAccountPrivilegeRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeactivateCloudAccountPrivilegeResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteApplicationClientSecretRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteApplicationClientSecretResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteApplicationFederatedCredentialRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteApplicationFederatedCredentialResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteApplicationRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteApplicationResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteApplicationRoleRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteApplicationRoleResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteApplicationTokenRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteApplicationTokenResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteAuthorizationResourceRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteAuthorizationResourceResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteAuthorizationRuleRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteAuthorizationRuleResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteBrandRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteBrandResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteClientPublicKeyRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteClientPublicKeyResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteCloudAccountRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteCloudAccountResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteCloudAccountRoleRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteCloudAccountRoleResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteCloudPermissionTemplateRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteCloudPermissionTemplateResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteConditionalAccessPolicyRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteConditionalAccessPolicyResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteCredentialProviderRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteCredentialProviderResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteCredentialRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteCredentialResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteCustomFieldRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteCustomFieldResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteCustomPrivacyPolicyRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteCustomPrivacyPolicyResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteDomainProxyTokenRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteDomainProxyTokenResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteDomainRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteDomainResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteFederatedCredentialProviderRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteFederatedCredentialProviderResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteGroupRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteGroupResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteIdentityProviderRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteIdentityProviderResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteInstanceRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteInstanceResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteNetworkAccessEndpointRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteNetworkAccessEndpointResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteNetworkZoneRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteNetworkZoneResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteOrganizationalUnitChildrenRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteOrganizationalUnitChildrenResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteOrganizationalUnitRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteOrganizationalUnitResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteResourceServerScopeRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteResourceServerScopeResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteTrustedOriginRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteTrustedOriginResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteUserRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteUserResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteUsersRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteUsersResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteWebAuthnAuthenticatorRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DeleteWebAuthnAuthenticatorResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableApplicationApiInvokeRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableApplicationApiInvokeResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableApplicationClientSecretRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableApplicationClientSecretResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableApplicationFederatedCredentialRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableApplicationFederatedCredentialResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableApplicationM2MClientRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableApplicationM2MClientResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableApplicationProvisioningRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableApplicationProvisioningResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableApplicationRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableApplicationResourceServerRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableApplicationResourceServerResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableApplicationResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableApplicationSsoRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableApplicationSsoResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableApplicationTokenRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableApplicationTokenResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableAuthorizationRuleRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableAuthorizationRuleResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableBrandRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableBrandResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableClientPublicKeyRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableClientPublicKeyResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableCloudAccountPrivilegeRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableCloudAccountPrivilegeResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableCloudAccountRoleRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableCloudAccountRoleResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableCloudPermissionTemplateRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableCloudPermissionTemplateResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableConditionalAccessPolicyRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableConditionalAccessPolicyResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableCredentialProviderRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableCredentialProviderResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableCredentialRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableCredentialResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableCustomFieldRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableCustomFieldResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableCustomPrivacyPolicyRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableCustomPrivacyPolicyResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableDomainProxyTokenRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableDomainProxyTokenResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableFederatedCredentialProviderRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableFederatedCredentialProviderResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableIdentityProviderAdvancedAbilityRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableIdentityProviderAdvancedAbilityResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableIdentityProviderAuthnRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableIdentityProviderAuthnResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableIdentityProviderUdPullRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableIdentityProviderUdPullResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableInitDomainAutoRedirectRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableInitDomainAutoRedirectResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableInternalAuthenticationSourceRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableInternalAuthenticationSourceResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableResourceServerCustomSubjectRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableResourceServerCustomSubjectResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableTrustedOriginRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableTrustedOriginResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableUserRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\DisableUserResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableApplicationApiInvokeRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableApplicationApiInvokeResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableApplicationClientSecretRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableApplicationClientSecretResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableApplicationFederatedCredentialRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableApplicationFederatedCredentialResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableApplicationM2MClientRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableApplicationM2MClientResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableApplicationProvisioningRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableApplicationProvisioningResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableApplicationRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableApplicationResourceServerRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableApplicationResourceServerResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableApplicationResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableApplicationSsoRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableApplicationSsoResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableApplicationTokenRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableApplicationTokenResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableAuthorizationRuleRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableAuthorizationRuleResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableBrandRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableBrandResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableClientPublicKeyRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableClientPublicKeyResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableCloudAccountPrivilegeRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableCloudAccountPrivilegeResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableCloudAccountRoleRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableCloudAccountRoleResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableCloudPermissionTemplateRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableCloudPermissionTemplateResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableConditionalAccessPolicyRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableConditionalAccessPolicyResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableCredentialProviderRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableCredentialProviderResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableCredentialRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableCredentialResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableCustomFieldRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableCustomFieldResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableCustomPrivacyPolicyRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableCustomPrivacyPolicyResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableDomainProxyTokenRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableDomainProxyTokenResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableFederatedCredentialProviderRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableFederatedCredentialProviderResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableIdentityProviderAdvancedAbilityRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableIdentityProviderAdvancedAbilityResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableIdentityProviderAuthnRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableIdentityProviderAuthnResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableIdentityProviderUdPullRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableIdentityProviderUdPullResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableInitDomainAutoRedirectRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableInitDomainAutoRedirectResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableInternalAuthenticationSourceRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableInternalAuthenticationSourceResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableResourceServerCustomSubjectRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableResourceServerCustomSubjectResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableTrustedOriginRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableTrustedOriginResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableUserRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\EnableUserResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ExecIdentityProviderMetadataUrlResolutionRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ExecIdentityProviderMetadataUrlResolutionResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ExecuteInstanceFailoverRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ExecuteInstanceFailoverResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GenerateDownloadUrlForSynchronizationJobRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GenerateDownloadUrlForSynchronizationJobResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GenerateFileImportTemplateRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GenerateFileImportTemplateResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GenerateOauthTokenRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GenerateOauthTokenResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GenerateUploadAuthRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GenerateUploadAuthResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GenerateWebAuthnAuthenticatorRegistrationUrlRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GenerateWebAuthnAuthenticatorRegistrationUrlResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetApplicationAdvancedConfigRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetApplicationAdvancedConfigResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetApplicationFederatedCredentialRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetApplicationFederatedCredentialResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetApplicationGrantScopeRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetApplicationGrantScopeResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetApplicationProvisioningConfigRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetApplicationProvisioningConfigResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetApplicationProvisioningScopeRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetApplicationProvisioningScopeResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetApplicationProvisioningUserPrimaryOrganizationalUnitRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetApplicationProvisioningUserPrimaryOrganizationalUnitResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetApplicationRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetApplicationResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetApplicationRoleRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetApplicationRoleResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetApplicationSsoConfigRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetApplicationSsoConfigResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetApplicationTemplateRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetApplicationTemplateResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetAuthorizationResourceRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetAuthorizationResourceResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetAuthorizationRuleRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetAuthorizationRuleResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetAuthorizationServerRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetAuthorizationServerResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetBrandRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetBrandResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetClientPublicKeyRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetClientPublicKeyResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetCloudAccountRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetCloudAccountResourceRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetCloudAccountResourceResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetCloudAccountResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetCloudAccountRoleRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetCloudAccountRoleResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetCloudPermissionTemplateRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetCloudPermissionTemplateResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetConditionalAccessPolicyRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetConditionalAccessPolicyResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetCredentialProviderRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetCredentialProviderResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetCredentialRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetCredentialResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetCustomFieldRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetCustomFieldResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetCustomPrivacyPolicyRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetCustomPrivacyPolicyResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetDomainDnsChallengeRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetDomainDnsChallengeResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetDomainRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetDomainResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetFederatedCredentialProviderRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetFederatedCredentialProviderResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetForgetPasswordConfigurationRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetForgetPasswordConfigurationResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetGlobalCloudAccountSystemRolePolicyRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetGlobalCloudAccountSystemRolePolicyResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetGroupRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetGroupResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetIdentityProviderAdvancedConfigurationRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetIdentityProviderAdvancedConfigurationResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetIdentityProviderRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetIdentityProviderResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetIdentityProviderStatusCheckJobRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetIdentityProviderStatusCheckJobResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetIdentityProviderUdPullConfigurationRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetIdentityProviderUdPullConfigurationResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetIdentityProviderUdPushConfigurationRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetIdentityProviderUdPushConfigurationResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetInstanceControlConfigurationRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetInstanceControlConfigurationResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetInstanceGlobalizationConfigRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetInstanceGlobalizationConfigResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetInstanceLicenseRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetInstanceLicenseResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetInstanceModuleInfoRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetInstanceModuleInfoResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetInstanceQuotaRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetInstanceQuotaResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetInstanceRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetInstanceResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetInstanceTrialStatusRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetInstanceTrialStatusResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetInventorySynchronizationJobRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetInventorySynchronizationJobResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetLoginRedirectApplicationForBrandRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetLoginRedirectApplicationForBrandResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetNetworkAccessEndpointRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetNetworkAccessEndpointResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetNetworkZoneRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetNetworkZoneResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetOrganizationalUnitRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetOrganizationalUnitResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetPasswordComplexityConfigurationRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetPasswordComplexityConfigurationResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetPasswordExpirationConfigurationRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetPasswordExpirationConfigurationResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetPasswordHistoryConfigurationRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetPasswordHistoryConfigurationResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetPasswordInitializationConfigurationRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetPasswordInitializationConfigurationResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetResourceServerScopeRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetResourceServerScopeResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetRootOrganizationalUnitRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetRootOrganizationalUnitResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetServiceQuotaRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetServiceQuotaResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetSynchronizationJobRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetSynchronizationJobResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetTrustedOriginRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetTrustedOriginResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetUserRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\GetUserResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListActionTrackEventTypesRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListActionTrackEventTypesResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListApplicationAccountsForUserRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListApplicationAccountsForUserResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListApplicationAccountsRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListApplicationAccountsResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListApplicationClientSecretsRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListApplicationClientSecretsResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListApplicationFederatedCredentialsForProviderRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListApplicationFederatedCredentialsForProviderResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListApplicationFederatedCredentialsRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListApplicationFederatedCredentialsResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListApplicationRolesRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListApplicationRolesResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListApplicationsForAuthorizationRuleRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListApplicationsForAuthorizationRuleResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListApplicationsForGroupRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListApplicationsForGroupResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListApplicationsForNetworkAccessEndpointRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListApplicationsForNetworkAccessEndpointResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListApplicationsForNetworkZoneRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListApplicationsForNetworkZoneResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListApplicationsForOrganizationalUnitRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListApplicationsForOrganizationalUnitResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListApplicationsForUserRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListApplicationsForUserResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListApplicationsRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListApplicationsResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListApplicationSupportedProvisionProtocolTypesRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListApplicationSupportedProvisionProtocolTypesResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListApplicationTokensRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListApplicationTokensResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListAuthorizationResourcesRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListAuthorizationResourcesResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListAuthorizationRulesForApplicationRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListAuthorizationRulesForApplicationResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListAuthorizationRulesForGroupRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListAuthorizationRulesForGroupResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListAuthorizationRulesForUserRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListAuthorizationRulesForUserResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListAuthorizationRulesRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListAuthorizationRulesResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListAuthorizationServersRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListAuthorizationServersResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListBrandsRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListBrandsResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListClientPublicKeysRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListClientPublicKeysResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListCloudAccountResourcesForCloudPermissionTemplateRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListCloudAccountResourcesForCloudPermissionTemplateResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListCloudAccountResourcesRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListCloudAccountResourcesResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListCloudAccountRolesRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListCloudAccountRolesResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListCloudAccountsRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListCloudAccountsResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListCloudPermissionTemplatesRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListCloudPermissionTemplatesResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListConditionalAccessPoliciesForApplicationRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListConditionalAccessPoliciesForApplicationResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListConditionalAccessPoliciesForNetworkZoneRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListConditionalAccessPoliciesForNetworkZoneResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListConditionalAccessPoliciesForUserRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListConditionalAccessPoliciesForUserResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListConditionalAccessPoliciesRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListConditionalAccessPoliciesResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListCredentialProvidersRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListCredentialProvidersResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListCredentialsRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListCredentialsResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListCustomPrivacyPoliciesForBrandRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListCustomPrivacyPoliciesForBrandResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListCustomPrivacyPoliciesRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListCustomPrivacyPoliciesResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListDomainProxyTokensRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListDomainProxyTokensResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListDomainsRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListDomainsResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListEiamInstancesRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListEiamInstancesResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListEiamRegionsResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListEventTypesRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListEventTypesResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListFederatedCredentialProvidersRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListFederatedCredentialProvidersResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListGroupsForApplicationRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListGroupsForApplicationResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListGroupsForAuthorizationRuleRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListGroupsForAuthorizationRuleResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListGroupsForResourceServerRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListGroupsForResourceServerResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListGroupsForUserRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListGroupsForUserResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListGroupsRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListGroupsResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListIdentityProvidersForNetworkAccessEndpointRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListIdentityProvidersForNetworkAccessEndpointResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListIdentityProvidersRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListIdentityProvidersResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListInstancesRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListInstancesResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListInventorySynchronizationJobsRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListInventorySynchronizationJobsResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListNetworkAccessEndpointAvailableRegionsResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListNetworkAccessEndpointAvailableZonesRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListNetworkAccessEndpointAvailableZonesResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListNetworkAccessEndpointsRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListNetworkAccessEndpointsResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListNetworkAccessPathsRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListNetworkAccessPathsResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListNetworkZonesRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListNetworkZonesResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListOrganizationalUnitParentsRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListOrganizationalUnitParentsResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListOrganizationalUnitsForApplicationRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListOrganizationalUnitsForApplicationResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListOrganizationalUnitsForResourceServerRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListOrganizationalUnitsForResourceServerResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListOrganizationalUnitsRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListOrganizationalUnitsResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListRegionsResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListResourceServerScopesRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListResourceServerScopesResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListResourceServersForUserRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListResourceServersForUserResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListSynchronizationJobsRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListSynchronizationJobsResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListTrustedOriginsRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListTrustedOriginsResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListUserAuthnSourceMappingsRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListUserAuthnSourceMappingsResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListUsersForApplicationRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListUsersForApplicationResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListUsersForAuthorizationRuleRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListUsersForAuthorizationRuleResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListUsersForGroupRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListUsersForGroupResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListUsersForResourceServerRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListUsersForResourceServerResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListUsersRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ListUsersResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ObtainApplicationClientSecretRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ObtainApplicationClientSecretResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ObtainApplicationTokenRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ObtainApplicationTokenResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ObtainCredentialRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ObtainCredentialResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ObtainDomainProxyTokenRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\ObtainDomainProxyTokenResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RemoveApplicationAccountFromUserRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RemoveApplicationAccountFromUserResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RemoveApplicationFromAuthorizationRuleRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RemoveApplicationFromAuthorizationRuleResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RemoveCustomPrivacyPoliciesFromBrandRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RemoveCustomPrivacyPoliciesFromBrandResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RemoveGroupFromAuthorizationRuleRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RemoveGroupFromAuthorizationRuleResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RemoveUserFromAuthorizationRuleRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RemoveUserFromAuthorizationRuleResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RemoveUserFromOrganizationalUnitsRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RemoveUserFromOrganizationalUnitsResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RemoveUsersFromGroupRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RemoveUsersFromGroupResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RenewFreeLicenseEndTimeRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RenewFreeLicenseEndTimeResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RevokeApplicationFromGroupsRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RevokeApplicationFromGroupsResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RevokeApplicationFromOrganizationalUnitsRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RevokeApplicationFromOrganizationalUnitsResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RevokeApplicationFromUsersRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RevokeApplicationFromUsersResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RevokeResourceServerFromClientRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RevokeResourceServerFromClientResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RevokeResourceServerScopesFromClientRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RevokeResourceServerScopesFromClientResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RevokeResourceServerScopesFromGroupRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RevokeResourceServerScopesFromGroupResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RevokeResourceServerScopesFromOrganizationalUnitRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RevokeResourceServerScopesFromOrganizationalUnitResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RevokeResourceServerScopesFromUserRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RevokeResourceServerScopesFromUserResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RunInventorySynchronizationJobRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RunInventorySynchronizationJobResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RunSynchronizationJobRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\RunSynchronizationJobResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetApplicationGrantScopeRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetApplicationGrantScopeResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetApplicationProvisioningConfigRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetApplicationProvisioningConfigResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetApplicationProvisioningScopeRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetApplicationProvisioningScopeResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetApplicationProvisioningUserPrimaryOrganizationalUnitRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetApplicationProvisioningUserPrimaryOrganizationalUnitResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetApplicationResourceServerIdentifierRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetApplicationResourceServerIdentifierResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetApplicationSsoConfigRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetApplicationSsoConfigResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetDefaultDomainRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetDefaultDomainResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetForgetPasswordConfigurationRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetForgetPasswordConfigurationResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetIdentityProviderAuthnConfigurationRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetIdentityProviderAuthnConfigurationResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetIdentityProviderUdPullConfigurationRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetIdentityProviderUdPullConfigurationResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetIdentityProviderUdPushConfigurationRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetIdentityProviderUdPushConfigurationResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetInstanceControlConfigurationRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetInstanceControlConfigurationResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetInstanceGlobalizationConfigRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetInstanceGlobalizationConfigResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetLoginRedirectApplicationForBrandRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetLoginRedirectApplicationForBrandResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetPasswordComplexityConfigurationRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetPasswordComplexityConfigurationResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetPasswordExpirationConfigurationRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetPasswordExpirationConfigurationResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetPasswordHistoryConfigurationRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetPasswordHistoryConfigurationResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetPasswordInitializationConfigurationRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetPasswordInitializationConfigurationResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetPrimaryClientPublicKeyRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetPrimaryClientPublicKeyResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetUserPrimaryOrganizationalUnitRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetUserPrimaryOrganizationalUnitResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetWebAuthnConfigurationRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\SetWebAuthnConfigurationResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UnbindTotpAuthenticatorRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UnbindTotpAuthenticatorResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UnbindUserAuthnSourceMappingRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UnbindUserAuthnSourceMappingResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UnlockUserRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UnlockUserResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateApplicationAdvancedConfigRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateApplicationAdvancedConfigResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateApplicationAuthorizationTypeRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateApplicationAuthorizationTypeResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateApplicationClientSecretExpirationTimeRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateApplicationClientSecretExpirationTimeResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateApplicationDescriptionRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateApplicationDescriptionResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateApplicationFederatedCredentialDescriptionRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateApplicationFederatedCredentialDescriptionResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateApplicationFederatedCredentialRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateApplicationFederatedCredentialResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateApplicationInfoRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateApplicationInfoResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateApplicationRoleDescriptionRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateApplicationRoleDescriptionResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateApplicationRoleRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateApplicationRoleResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateApplicationSsoFormParamsRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateApplicationSsoFormParamsResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateApplicationTokenExpirationTimeRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateApplicationTokenExpirationTimeResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateAuthorizationRuleApplicationAttachmentRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateAuthorizationRuleApplicationAttachmentResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateAuthorizationRuleDescriptionRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateAuthorizationRuleDescriptionResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateAuthorizationRuleGroupAttachmentRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateAuthorizationRuleGroupAttachmentResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateAuthorizationRuleRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateAuthorizationRuleResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateAuthorizationRuleUserAttachmentRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateAuthorizationRuleUserAttachmentResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateAuthorizationServerDescriptionRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateAuthorizationServerDescriptionResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateAuthorizationServerRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateAuthorizationServerResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateBrandRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateBrandResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateCloudAccountDescriptionRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateCloudAccountDescriptionResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateCloudAccountRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateCloudAccountResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateCloudAccountRoleDescriptionRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateCloudAccountRoleDescriptionResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateCloudPermissionTemplateRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateCloudPermissionTemplateResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateConditionalAccessPolicyDescriptionRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateConditionalAccessPolicyDescriptionResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateConditionalAccessPolicyRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateConditionalAccessPolicyResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateCredentialDescriptionRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateCredentialDescriptionResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateCredentialProviderDescriptionRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateCredentialProviderDescriptionResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateCredentialProviderRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateCredentialProviderResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateCredentialRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateCredentialResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateCustomPrivacyPolicyRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateCustomPrivacyPolicyResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateDomainBrandRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateDomainBrandResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateDomainIcpNumberRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateDomainIcpNumberResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateFederatedCredentialProviderDescriptionRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateFederatedCredentialProviderDescriptionResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateFederatedCredentialProviderRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateFederatedCredentialProviderResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateGroupDescriptionRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateGroupDescriptionResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateGroupRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateGroupResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateIdentityProviderRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateIdentityProviderResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateInstanceDescriptionRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateInstanceDescriptionResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateNetworkAccessEndpointNameRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateNetworkAccessEndpointNameResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateNetworkZoneDescriptionRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateNetworkZoneDescriptionResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateNetworkZoneRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateNetworkZoneResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateOrganizationalUnitDescriptionRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateOrganizationalUnitDescriptionResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateOrganizationalUnitParentIdRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateOrganizationalUnitParentIdResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateOrganizationalUnitRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateOrganizationalUnitResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateResourceServerScopeRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateResourceServerScopeResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateTrustedOriginRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateTrustedOriginResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateUserDescriptionRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateUserDescriptionResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateUserPasswordRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateUserPasswordResponse;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateUserRequest;
use AlibabaCloud\SDK\Eiam\V20211201\Models\UpdateUserResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Eiam extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'Eiam';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('eiam', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
    }

    /**
     * @param string   $productId
     * @param string   $regionId
     * @param string   $endpointRule
     * @param string   $network
     * @param string   $suffix
     * @param string[] $endpointMap
     * @param string   $endpoint
     *
     * @return string
     */
    public function getEndpoint($productId, $regionId, $endpointRule, $network, $suffix, $endpointMap, $endpoint)
    {
        if (null !== $endpoint) {
            return $endpoint;
        }

        if (null !== $endpointMap && null !== @$endpointMap[$regionId]) {
            return @$endpointMap[$regionId];
        }

        return Utils::getEndpointRules($productId, $regionId, $endpointRule, $network, $suffix);
    }

    /**
     * Activates privileged access hosting for a cloud account.
     *
     * @param request - ActivateCloudAccountPrivilegeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ActivateCloudAccountPrivilegeResponse
     *
     * @param ActivateCloudAccountPrivilegeRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return ActivateCloudAccountPrivilegeResponse
     */
    public function activateCloudAccountPrivilegeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->cloudAccountId) {
            @$query['CloudAccountId'] = $request->cloudAccountId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ActivateCloudAccountPrivilege',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ActivateCloudAccountPrivilegeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Activates privileged access hosting for a cloud account.
     *
     * @param request - ActivateCloudAccountPrivilegeRequest
     *
     * @returns ActivateCloudAccountPrivilegeResponse
     *
     * @param ActivateCloudAccountPrivilegeRequest $request
     *
     * @return ActivateCloudAccountPrivilegeResponse
     */
    public function activateCloudAccountPrivilege($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->activateCloudAccountPrivilegeWithOptions($request, $runtime);
    }

    /**
     * Adds an application account for a specified employee in the current application.
     *
     * @param request - AddApplicationAccountToUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddApplicationAccountToUserResponse
     *
     * @param AddApplicationAccountToUserRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return AddApplicationAccountToUserResponse
     */
    public function addApplicationAccountToUserWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->applicationUsername) {
            @$query['ApplicationUsername'] = $request->applicationUsername;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddApplicationAccountToUser',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddApplicationAccountToUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds an application account for a specified employee in the current application.
     *
     * @param request - AddApplicationAccountToUserRequest
     *
     * @returns AddApplicationAccountToUserResponse
     *
     * @param AddApplicationAccountToUserRequest $request
     *
     * @return AddApplicationAccountToUserResponse
     */
    public function addApplicationAccountToUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addApplicationAccountToUserWithOptions($request, $runtime);
    }

    /**
     * Adds an application to an authorization rule.
     *
     * @param request - AddApplicationToAuthorizationRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddApplicationToAuthorizationRuleResponse
     *
     * @param AddApplicationToAuthorizationRuleRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return AddApplicationToAuthorizationRuleResponse
     */
    public function addApplicationToAuthorizationRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->authorizationRuleId) {
            @$query['AuthorizationRuleId'] = $request->authorizationRuleId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->validityPeriod) {
            @$query['ValidityPeriod'] = $request->validityPeriod;
        }

        if (null !== $request->validityType) {
            @$query['ValidityType'] = $request->validityType;
        }

        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AddApplicationToAuthorizationRule',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddApplicationToAuthorizationRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds an application to an authorization rule.
     *
     * @param request - AddApplicationToAuthorizationRuleRequest
     *
     * @returns AddApplicationToAuthorizationRuleResponse
     *
     * @param AddApplicationToAuthorizationRuleRequest $request
     *
     * @return AddApplicationToAuthorizationRuleResponse
     */
    public function addApplicationToAuthorizationRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addApplicationToAuthorizationRuleWithOptions($request, $runtime);
    }

    /**
     * Adds custom privacy policies to a brand.
     *
     * @param request - AddCustomPrivacyPoliciesToBrandRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddCustomPrivacyPoliciesToBrandResponse
     *
     * @param AddCustomPrivacyPoliciesToBrandRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return AddCustomPrivacyPoliciesToBrandResponse
     */
    public function addCustomPrivacyPoliciesToBrandWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->brandId) {
            @$query['BrandId'] = $request->brandId;
        }

        if (null !== $request->customPrivacyPolicyIds) {
            @$query['CustomPrivacyPolicyIds'] = $request->customPrivacyPolicyIds;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddCustomPrivacyPoliciesToBrand',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddCustomPrivacyPoliciesToBrandResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds custom privacy policies to a brand.
     *
     * @param request - AddCustomPrivacyPoliciesToBrandRequest
     *
     * @returns AddCustomPrivacyPoliciesToBrandResponse
     *
     * @param AddCustomPrivacyPoliciesToBrandRequest $request
     *
     * @return AddCustomPrivacyPoliciesToBrandResponse
     */
    public function addCustomPrivacyPoliciesToBrand($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addCustomPrivacyPoliciesToBrandWithOptions($request, $runtime);
    }

    /**
     * Adds a group to an authorization rule.
     *
     * @param request - AddGroupToAuthorizationRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddGroupToAuthorizationRuleResponse
     *
     * @param AddGroupToAuthorizationRuleRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return AddGroupToAuthorizationRuleResponse
     */
    public function addGroupToAuthorizationRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authorizationRuleId) {
            @$query['AuthorizationRuleId'] = $request->authorizationRuleId;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->validityPeriod) {
            @$query['ValidityPeriod'] = $request->validityPeriod;
        }

        if (null !== $request->validityType) {
            @$query['ValidityType'] = $request->validityType;
        }

        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AddGroupToAuthorizationRule',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddGroupToAuthorizationRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds a group to an authorization rule.
     *
     * @param request - AddGroupToAuthorizationRuleRequest
     *
     * @returns AddGroupToAuthorizationRuleResponse
     *
     * @param AddGroupToAuthorizationRuleRequest $request
     *
     * @return AddGroupToAuthorizationRuleResponse
     */
    public function addGroupToAuthorizationRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addGroupToAuthorizationRuleWithOptions($request, $runtime);
    }

    /**
     * Adds an account to an authorization rule.
     *
     * @param request - AddUserToAuthorizationRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddUserToAuthorizationRuleResponse
     *
     * @param AddUserToAuthorizationRuleRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return AddUserToAuthorizationRuleResponse
     */
    public function addUserToAuthorizationRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authorizationRuleId) {
            @$query['AuthorizationRuleId'] = $request->authorizationRuleId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        if (null !== $request->validityPeriod) {
            @$query['ValidityPeriod'] = $request->validityPeriod;
        }

        if (null !== $request->validityType) {
            @$query['ValidityType'] = $request->validityType;
        }

        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AddUserToAuthorizationRule',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddUserToAuthorizationRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds an account to an authorization rule.
     *
     * @param request - AddUserToAuthorizationRuleRequest
     *
     * @returns AddUserToAuthorizationRuleResponse
     *
     * @param AddUserToAuthorizationRuleRequest $request
     *
     * @return AddUserToAuthorizationRuleResponse
     */
    public function addUserToAuthorizationRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addUserToAuthorizationRuleWithOptions($request, $runtime);
    }

    /**
     * Adds a specified EIAM account to multiple EIAM organizations. If the account already belongs to an organization, the operation returns a success response.
     *
     * @param request - AddUserToOrganizationalUnitsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddUserToOrganizationalUnitsResponse
     *
     * @param AddUserToOrganizationalUnitsRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return AddUserToOrganizationalUnitsResponse
     */
    public function addUserToOrganizationalUnitsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->organizationalUnitIds) {
            @$query['OrganizationalUnitIds'] = $request->organizationalUnitIds;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddUserToOrganizationalUnits',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddUserToOrganizationalUnitsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds a specified EIAM account to multiple EIAM organizations. If the account already belongs to an organization, the operation returns a success response.
     *
     * @param request - AddUserToOrganizationalUnitsRequest
     *
     * @returns AddUserToOrganizationalUnitsResponse
     *
     * @param AddUserToOrganizationalUnitsRequest $request
     *
     * @return AddUserToOrganizationalUnitsResponse
     */
    public function addUserToOrganizationalUnits($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addUserToOrganizationalUnitsWithOptions($request, $runtime);
    }

    /**
     * Adds multiple EIAM accounts to a specified EIAM account group.
     *
     * @param request - AddUsersToGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddUsersToGroupResponse
     *
     * @param AddUsersToGroupRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return AddUsersToGroupResponse
     */
    public function addUsersToGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->userIds) {
            @$query['UserIds'] = $request->userIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddUsersToGroup',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddUsersToGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds multiple EIAM accounts to a specified EIAM account group.
     *
     * @param request - AddUsersToGroupRequest
     *
     * @returns AddUsersToGroupResponse
     *
     * @param AddUsersToGroupRequest $request
     *
     * @return AddUsersToGroupResponse
     */
    public function addUsersToGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addUsersToGroupWithOptions($request, $runtime);
    }

    /**
     * Grants multiple EIAM groups access to an application in batches.
     *
     * @param request - AuthorizeApplicationToGroupsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AuthorizeApplicationToGroupsResponse
     *
     * @param AuthorizeApplicationToGroupsRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return AuthorizeApplicationToGroupsResponse
     */
    public function authorizeApplicationToGroupsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->applicationRoleId) {
            @$query['ApplicationRoleId'] = $request->applicationRoleId;
        }

        if (null !== $request->groupIds) {
            @$query['GroupIds'] = $request->groupIds;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AuthorizeApplicationToGroups',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AuthorizeApplicationToGroupsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Grants multiple EIAM groups access to an application in batches.
     *
     * @param request - AuthorizeApplicationToGroupsRequest
     *
     * @returns AuthorizeApplicationToGroupsResponse
     *
     * @param AuthorizeApplicationToGroupsRequest $request
     *
     * @return AuthorizeApplicationToGroupsResponse
     */
    public function authorizeApplicationToGroups($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->authorizeApplicationToGroupsWithOptions($request, $runtime);
    }

    /**
     * Grants multiple EIAM organizations access to an application.
     *
     * @param request - AuthorizeApplicationToOrganizationalUnitsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AuthorizeApplicationToOrganizationalUnitsResponse
     *
     * @param AuthorizeApplicationToOrganizationalUnitsRequest $request
     * @param RuntimeOptions                                   $runtime
     *
     * @return AuthorizeApplicationToOrganizationalUnitsResponse
     */
    public function authorizeApplicationToOrganizationalUnitsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->applicationRoleId) {
            @$query['ApplicationRoleId'] = $request->applicationRoleId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->organizationalUnitIds) {
            @$query['OrganizationalUnitIds'] = $request->organizationalUnitIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AuthorizeApplicationToOrganizationalUnits',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AuthorizeApplicationToOrganizationalUnitsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Grants multiple EIAM organizations access to an application.
     *
     * @param request - AuthorizeApplicationToOrganizationalUnitsRequest
     *
     * @returns AuthorizeApplicationToOrganizationalUnitsResponse
     *
     * @param AuthorizeApplicationToOrganizationalUnitsRequest $request
     *
     * @return AuthorizeApplicationToOrganizationalUnitsResponse
     */
    public function authorizeApplicationToOrganizationalUnits($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->authorizeApplicationToOrganizationalUnitsWithOptions($request, $runtime);
    }

    /**
     * Grants multiple EIAM accounts access to an application.
     *
     * @param request - AuthorizeApplicationToUsersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AuthorizeApplicationToUsersResponse
     *
     * @param AuthorizeApplicationToUsersRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return AuthorizeApplicationToUsersResponse
     */
    public function authorizeApplicationToUsersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->applicationRoleId) {
            @$query['ApplicationRoleId'] = $request->applicationRoleId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->userIds) {
            @$query['UserIds'] = $request->userIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AuthorizeApplicationToUsers',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AuthorizeApplicationToUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Grants multiple EIAM accounts access to an application.
     *
     * @param request - AuthorizeApplicationToUsersRequest
     *
     * @returns AuthorizeApplicationToUsersResponse
     *
     * @param AuthorizeApplicationToUsersRequest $request
     *
     * @return AuthorizeApplicationToUsersResponse
     */
    public function authorizeApplicationToUsers($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->authorizeApplicationToUsersWithOptions($request, $runtime);
    }

    /**
     * Grants the scope permissions under a specified resource server to a client application.
     *
     * @param request - AuthorizeResourceServerScopesToClientRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AuthorizeResourceServerScopesToClientResponse
     *
     * @param AuthorizeResourceServerScopesToClientRequest $request
     * @param RuntimeOptions                               $runtime
     *
     * @return AuthorizeResourceServerScopesToClientResponse
     */
    public function authorizeResourceServerScopesToClientWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientApplicationId) {
            @$query['ClientApplicationId'] = $request->clientApplicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->resourceServerApplicationId) {
            @$query['ResourceServerApplicationId'] = $request->resourceServerApplicationId;
        }

        if (null !== $request->resourceServerScopeIds) {
            @$query['ResourceServerScopeIds'] = $request->resourceServerScopeIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AuthorizeResourceServerScopesToClient',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AuthorizeResourceServerScopesToClientResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Grants the scope permissions under a specified resource server to a client application.
     *
     * @param request - AuthorizeResourceServerScopesToClientRequest
     *
     * @returns AuthorizeResourceServerScopesToClientResponse
     *
     * @param AuthorizeResourceServerScopesToClientRequest $request
     *
     * @return AuthorizeResourceServerScopesToClientResponse
     */
    public function authorizeResourceServerScopesToClient($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->authorizeResourceServerScopesToClientWithOptions($request, $runtime);
    }

    /**
     * Grants the scope permissions under a specified resource server to a group.
     *
     * @param request - AuthorizeResourceServerScopesToGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AuthorizeResourceServerScopesToGroupResponse
     *
     * @param AuthorizeResourceServerScopesToGroupRequest $request
     * @param RuntimeOptions                              $runtime
     *
     * @return AuthorizeResourceServerScopesToGroupResponse
     */
    public function authorizeResourceServerScopesToGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->resourceServerScopeIds) {
            @$query['ResourceServerScopeIds'] = $request->resourceServerScopeIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AuthorizeResourceServerScopesToGroup',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AuthorizeResourceServerScopesToGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Grants the scope permissions under a specified resource server to a group.
     *
     * @param request - AuthorizeResourceServerScopesToGroupRequest
     *
     * @returns AuthorizeResourceServerScopesToGroupResponse
     *
     * @param AuthorizeResourceServerScopesToGroupRequest $request
     *
     * @return AuthorizeResourceServerScopesToGroupResponse
     */
    public function authorizeResourceServerScopesToGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->authorizeResourceServerScopesToGroupWithOptions($request, $runtime);
    }

    /**
     * Grants scope permissions of a specified resource server to an organization.
     *
     * @param request - AuthorizeResourceServerScopesToOrganizationalUnitRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AuthorizeResourceServerScopesToOrganizationalUnitResponse
     *
     * @param AuthorizeResourceServerScopesToOrganizationalUnitRequest $request
     * @param RuntimeOptions                                           $runtime
     *
     * @return AuthorizeResourceServerScopesToOrganizationalUnitResponse
     */
    public function authorizeResourceServerScopesToOrganizationalUnitWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->organizationalUnitId) {
            @$query['OrganizationalUnitId'] = $request->organizationalUnitId;
        }

        if (null !== $request->resourceServerScopeIds) {
            @$query['ResourceServerScopeIds'] = $request->resourceServerScopeIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AuthorizeResourceServerScopesToOrganizationalUnit',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AuthorizeResourceServerScopesToOrganizationalUnitResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Grants scope permissions of a specified resource server to an organization.
     *
     * @param request - AuthorizeResourceServerScopesToOrganizationalUnitRequest
     *
     * @returns AuthorizeResourceServerScopesToOrganizationalUnitResponse
     *
     * @param AuthorizeResourceServerScopesToOrganizationalUnitRequest $request
     *
     * @return AuthorizeResourceServerScopesToOrganizationalUnitResponse
     */
    public function authorizeResourceServerScopesToOrganizationalUnit($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->authorizeResourceServerScopesToOrganizationalUnitWithOptions($request, $runtime);
    }

    /**
     * Grants scope permissions under a specified resource server to an account.
     *
     * @param request - AuthorizeResourceServerScopesToUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AuthorizeResourceServerScopesToUserResponse
     *
     * @param AuthorizeResourceServerScopesToUserRequest $request
     * @param RuntimeOptions                             $runtime
     *
     * @return AuthorizeResourceServerScopesToUserResponse
     */
    public function authorizeResourceServerScopesToUserWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->resourceServerScopeIds) {
            @$query['ResourceServerScopeIds'] = $request->resourceServerScopeIds;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AuthorizeResourceServerScopesToUser',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AuthorizeResourceServerScopesToUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Grants scope permissions under a specified resource server to an account.
     *
     * @param request - AuthorizeResourceServerScopesToUserRequest
     *
     * @returns AuthorizeResourceServerScopesToUserResponse
     *
     * @param AuthorizeResourceServerScopesToUserRequest $request
     *
     * @return AuthorizeResourceServerScopesToUserResponse
     */
    public function authorizeResourceServerScopesToUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->authorizeResourceServerScopesToUserWithOptions($request, $runtime);
    }

    /**
     * Authorizes a specified ResourceServer for a client application.
     *
     * @param request - AuthorizeResourceServerToClientRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AuthorizeResourceServerToClientResponse
     *
     * @param AuthorizeResourceServerToClientRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return AuthorizeResourceServerToClientResponse
     */
    public function authorizeResourceServerToClientWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientApplicationId) {
            @$query['ClientApplicationId'] = $request->clientApplicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->resourceServerApplicationId) {
            @$query['ResourceServerApplicationId'] = $request->resourceServerApplicationId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AuthorizeResourceServerToClient',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AuthorizeResourceServerToClientResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Authorizes a specified ResourceServer for a client application.
     *
     * @param request - AuthorizeResourceServerToClientRequest
     *
     * @returns AuthorizeResourceServerToClientResponse
     *
     * @param AuthorizeResourceServerToClientRequest $request
     *
     * @return AuthorizeResourceServerToClientResponse
     */
    public function authorizeResourceServerToClient($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->authorizeResourceServerToClientWithOptions($request, $runtime);
    }

    /**
     * Binds a third-party logon account.
     *
     * @param request - BindUserAuthnSourceMappingRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BindUserAuthnSourceMappingResponse
     *
     * @param BindUserAuthnSourceMappingRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return BindUserAuthnSourceMappingResponse
     */
    public function bindUserAuthnSourceMappingWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->identityProviderId) {
            @$query['IdentityProviderId'] = $request->identityProviderId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->userExternalId) {
            @$query['UserExternalId'] = $request->userExternalId;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'BindUserAuthnSourceMapping',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return BindUserAuthnSourceMappingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Binds a third-party logon account.
     *
     * @param request - BindUserAuthnSourceMappingRequest
     *
     * @returns BindUserAuthnSourceMappingResponse
     *
     * @param BindUserAuthnSourceMappingRequest $request
     *
     * @return BindUserAuthnSourceMappingResponse
     */
    public function bindUserAuthnSourceMapping($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->bindUserAuthnSourceMappingWithOptions($request, $runtime);
    }

    /**
     * Checks whether the primary organizational unit for application synchronization is within the application synchronization scope.
     *
     * @param request - CheckApplicationProvisioningUserPrimaryOrganizationalUnitRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CheckApplicationProvisioningUserPrimaryOrganizationalUnitResponse
     *
     * @param CheckApplicationProvisioningUserPrimaryOrganizationalUnitRequest $request
     * @param RuntimeOptions                                                   $runtime
     *
     * @return CheckApplicationProvisioningUserPrimaryOrganizationalUnitResponse
     */
    public function checkApplicationProvisioningUserPrimaryOrganizationalUnitWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->userPrimaryOrganizationalUnitId) {
            @$query['UserPrimaryOrganizationalUnitId'] = $request->userPrimaryOrganizationalUnitId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CheckApplicationProvisioningUserPrimaryOrganizationalUnit',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CheckApplicationProvisioningUserPrimaryOrganizationalUnitResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Checks whether the primary organizational unit for application synchronization is within the application synchronization scope.
     *
     * @param request - CheckApplicationProvisioningUserPrimaryOrganizationalUnitRequest
     *
     * @returns CheckApplicationProvisioningUserPrimaryOrganizationalUnitResponse
     *
     * @param CheckApplicationProvisioningUserPrimaryOrganizationalUnitRequest $request
     *
     * @return CheckApplicationProvisioningUserPrimaryOrganizationalUnitResponse
     */
    public function checkApplicationProvisioningUserPrimaryOrganizationalUnit($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->checkApplicationProvisioningUserPrimaryOrganizationalUnitWithOptions($request, $runtime);
    }

    /**
     * Checks whether an instance can be deleted.
     *
     * @param request - CheckInstanceForDeleteRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CheckInstanceForDeleteResponse
     *
     * @param CheckInstanceForDeleteRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return CheckInstanceForDeleteResponse
     */
    public function checkInstanceForDeleteWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CheckInstanceForDelete',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CheckInstanceForDeleteResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Checks whether an instance can be deleted.
     *
     * @param request - CheckInstanceForDeleteRequest
     *
     * @returns CheckInstanceForDeleteResponse
     *
     * @param CheckInstanceForDeleteRequest $request
     *
     * @return CheckInstanceForDeleteResponse
     */
    public function checkInstanceForDelete($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->checkInstanceForDeleteWithOptions($request, $runtime);
    }

    /**
     * Checks whether an instance has a specific module feature.
     *
     * @param request - CheckInstanceModuleStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CheckInstanceModuleStatusResponse
     *
     * @param CheckInstanceModuleStatusRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return CheckInstanceModuleStatusResponse
     */
    public function checkInstanceModuleStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->featureKey) {
            @$query['FeatureKey'] = $request->featureKey;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->moduleKey) {
            @$query['ModuleKey'] = $request->moduleKey;
        }

        if (null !== $request->resourceLabelKey) {
            @$query['ResourceLabelKey'] = $request->resourceLabelKey;
        }

        if (null !== $request->resourceLabelValue) {
            @$query['ResourceLabelValue'] = $request->resourceLabelValue;
        }

        if (null !== $request->subFeatureKey) {
            @$query['SubFeatureKey'] = $request->subFeatureKey;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CheckInstanceModuleStatus',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CheckInstanceModuleStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Checks whether an instance has a specific module feature.
     *
     * @param request - CheckInstanceModuleStatusRequest
     *
     * @returns CheckInstanceModuleStatusResponse
     *
     * @param CheckInstanceModuleStatusRequest $request
     *
     * @return CheckInstanceModuleStatusResponse
     */
    public function checkInstanceModuleStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->checkInstanceModuleStatusWithOptions($request, $runtime);
    }

    /**
     * Creates an application resource in a specified EIAM instance.
     *
     * @remarks
     * EIAM currently supports two standard application single sign-on (SSO) protocols: SAML 2.0 and OIDC. This parameter cannot be changed after it is specified. Create an application based on the SSO Protocol Type used in your actual business scenario.
     *
     * @param request - CreateApplicationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateApplicationResponse
     *
     * @param CreateApplicationRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return CreateApplicationResponse
     */
    public function createApplicationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationIdentityType) {
            @$query['ApplicationIdentityType'] = $request->applicationIdentityType;
        }

        if (null !== $request->applicationName) {
            @$query['ApplicationName'] = $request->applicationName;
        }

        if (null !== $request->applicationOwner) {
            @$query['ApplicationOwner'] = $request->applicationOwner;
        }

        if (null !== $request->applicationSceneType) {
            @$query['ApplicationSceneType'] = $request->applicationSceneType;
        }

        if (null !== $request->applicationSourceType) {
            @$query['ApplicationSourceType'] = $request->applicationSourceType;
        }

        if (null !== $request->applicationTemplateId) {
            @$query['ApplicationTemplateId'] = $request->applicationTemplateId;
        }

        if (null !== $request->customFields) {
            @$query['CustomFields'] = $request->customFields;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->logoUrl) {
            @$query['LogoUrl'] = $request->logoUrl;
        }

        if (null !== $request->ssoType) {
            @$query['SsoType'] = $request->ssoType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateApplication',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateApplicationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an application resource in a specified EIAM instance.
     *
     * @remarks
     * EIAM currently supports two standard application single sign-on (SSO) protocols: SAML 2.0 and OIDC. This parameter cannot be changed after it is specified. Create an application based on the SSO Protocol Type used in your actual business scenario.
     *
     * @param request - CreateApplicationRequest
     *
     * @returns CreateApplicationResponse
     *
     * @param CreateApplicationRequest $request
     *
     * @return CreateApplicationResponse
     */
    public function createApplication($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createApplicationWithOptions($request, $runtime);
    }

    /**
     * Creates a client secret for an EIAM application. You can create a maximum of two client secrets for a single EIAM application.
     *
     * @param request - CreateApplicationClientSecretRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateApplicationClientSecretResponse
     *
     * @param CreateApplicationClientSecretRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return CreateApplicationClientSecretResponse
     */
    public function createApplicationClientSecretWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->expirationTime) {
            @$query['ExpirationTime'] = $request->expirationTime;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateApplicationClientSecret',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateApplicationClientSecretResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a client secret for an EIAM application. You can create a maximum of two client secrets for a single EIAM application.
     *
     * @param request - CreateApplicationClientSecretRequest
     *
     * @returns CreateApplicationClientSecretResponse
     *
     * @param CreateApplicationClientSecretRequest $request
     *
     * @return CreateApplicationClientSecretResponse
     */
    public function createApplicationClientSecret($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createApplicationClientSecretWithOptions($request, $runtime);
    }

    /**
     * Creates an application federated credential.
     *
     * @param request - CreateApplicationFederatedCredentialRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateApplicationFederatedCredentialResponse
     *
     * @param CreateApplicationFederatedCredentialRequest $request
     * @param RuntimeOptions                              $runtime
     *
     * @return CreateApplicationFederatedCredentialResponse
     */
    public function createApplicationFederatedCredentialWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationFederatedCredentialName) {
            @$query['ApplicationFederatedCredentialName'] = $request->applicationFederatedCredentialName;
        }

        if (null !== $request->applicationFederatedCredentialType) {
            @$query['ApplicationFederatedCredentialType'] = $request->applicationFederatedCredentialType;
        }

        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->attributeMappings) {
            @$query['AttributeMappings'] = $request->attributeMappings;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->federatedCredentialProviderId) {
            @$query['FederatedCredentialProviderId'] = $request->federatedCredentialProviderId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->oidcVerificationConfig) {
            @$query['OidcVerificationConfig'] = $request->oidcVerificationConfig;
        }

        if (null !== $request->pkcs7VerificationConfig) {
            @$query['Pkcs7VerificationConfig'] = $request->pkcs7VerificationConfig;
        }

        if (null !== $request->verificationCondition) {
            @$query['VerificationCondition'] = $request->verificationCondition;
        }

        if (null !== $request->verificationMode) {
            @$query['VerificationMode'] = $request->verificationMode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateApplicationFederatedCredential',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateApplicationFederatedCredentialResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an application federated credential.
     *
     * @param request - CreateApplicationFederatedCredentialRequest
     *
     * @returns CreateApplicationFederatedCredentialResponse
     *
     * @param CreateApplicationFederatedCredentialRequest $request
     *
     * @return CreateApplicationFederatedCredentialResponse
     */
    public function createApplicationFederatedCredential($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createApplicationFederatedCredentialWithOptions($request, $runtime);
    }

    /**
     * Creates an application role.
     *
     * @param request - CreateApplicationRoleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateApplicationRoleResponse
     *
     * @param CreateApplicationRoleRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return CreateApplicationRoleResponse
     */
    public function createApplicationRoleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->applicationRoleName) {
            @$query['ApplicationRoleName'] = $request->applicationRoleName;
        }

        if (null !== $request->applicationRoleValue) {
            @$query['ApplicationRoleValue'] = $request->applicationRoleValue;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateApplicationRole',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateApplicationRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an application role.
     *
     * @param request - CreateApplicationRoleRequest
     *
     * @returns CreateApplicationRoleResponse
     *
     * @param CreateApplicationRoleRequest $request
     *
     * @return CreateApplicationRoleResponse
     */
    public function createApplicationRole($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createApplicationRoleWithOptions($request, $runtime);
    }

    /**
     * Creates an application token.
     *
     * @param request - CreateApplicationTokenRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateApplicationTokenResponse
     *
     * @param CreateApplicationTokenRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return CreateApplicationTokenResponse
     */
    public function createApplicationTokenWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->applicationTokenType) {
            @$query['ApplicationTokenType'] = $request->applicationTokenType;
        }

        if (null !== $request->expirationTime) {
            @$query['ExpirationTime'] = $request->expirationTime;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateApplicationToken',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateApplicationTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an application token.
     *
     * @param request - CreateApplicationTokenRequest
     *
     * @returns CreateApplicationTokenResponse
     *
     * @param CreateApplicationTokenRequest $request
     *
     * @return CreateApplicationTokenResponse
     */
    public function createApplicationToken($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createApplicationTokenWithOptions($request, $runtime);
    }

    /**
     * Creates an authorization resource.
     *
     * @param request - CreateAuthorizationResourceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAuthorizationResourceResponse
     *
     * @param CreateAuthorizationResourceRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return CreateAuthorizationResourceResponse
     */
    public function createAuthorizationResourceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authorizationResourceEntityId) {
            @$query['AuthorizationResourceEntityId'] = $request->authorizationResourceEntityId;
        }

        if (null !== $request->authorizationResourceEntityType) {
            @$query['AuthorizationResourceEntityType'] = $request->authorizationResourceEntityType;
        }

        if (null !== $request->authorizationRuleId) {
            @$query['AuthorizationRuleId'] = $request->authorizationRuleId;
        }

        if (null !== $request->condition) {
            @$query['Condition'] = $request->condition;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateAuthorizationResource',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateAuthorizationResourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an authorization resource.
     *
     * @param request - CreateAuthorizationResourceRequest
     *
     * @returns CreateAuthorizationResourceResponse
     *
     * @param CreateAuthorizationResourceRequest $request
     *
     * @return CreateAuthorizationResourceResponse
     */
    public function createAuthorizationResource($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createAuthorizationResourceWithOptions($request, $runtime);
    }

    /**
     * Creates an authorization rule.
     *
     * @param request - CreateAuthorizationRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAuthorizationRuleResponse
     *
     * @param CreateAuthorizationRuleRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return CreateAuthorizationRuleResponse
     */
    public function createAuthorizationRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authorizationResourceScope) {
            @$query['AuthorizationResourceScope'] = $request->authorizationResourceScope;
        }

        if (null !== $request->authorizationRuleName) {
            @$query['AuthorizationRuleName'] = $request->authorizationRuleName;
        }

        if (null !== $request->authorizationRuleScenarioLabel) {
            @$query['AuthorizationRuleScenarioLabel'] = $request->authorizationRuleScenarioLabel;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->projectId) {
            @$query['ProjectId'] = $request->projectId;
        }

        if (null !== $request->subjectType) {
            @$query['SubjectType'] = $request->subjectType;
        }

        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateAuthorizationRule',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateAuthorizationRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an authorization rule.
     *
     * @param request - CreateAuthorizationRuleRequest
     *
     * @returns CreateAuthorizationRuleResponse
     *
     * @param CreateAuthorizationRuleRequest $request
     *
     * @return CreateAuthorizationRuleResponse
     */
    public function createAuthorizationRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createAuthorizationRuleWithOptions($request, $runtime);
    }

    /**
     * Creates a brand.
     *
     * @param request - CreateBrandRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateBrandResponse
     *
     * @param CreateBrandRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return CreateBrandResponse
     */
    public function createBrandWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->brandName) {
            @$query['BrandName'] = $request->brandName;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateBrand',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateBrandResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a brand.
     *
     * @param request - CreateBrandRequest
     *
     * @returns CreateBrandResponse
     *
     * @param CreateBrandRequest $request
     *
     * @return CreateBrandResponse
     */
    public function createBrand($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createBrandWithOptions($request, $runtime);
    }

    /**
     * Creates a ClientPublicKey for an application. When a machine-to-machine (M2M) client uses the PRIVATE_KEY_JWT method to request the token endpoint, this public key is used by the M2M authorization server to verify the assertion carried in the request.
     *
     * @param request - CreateClientPublicKeyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateClientPublicKeyResponse
     *
     * @param CreateClientPublicKeyRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return CreateClientPublicKeyResponse
     */
    public function createClientPublicKeyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->algorithmType) {
            @$query['AlgorithmType'] = $request->algorithmType;
        }

        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->publicKey) {
            @$query['PublicKey'] = $request->publicKey;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateClientPublicKey',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateClientPublicKeyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a ClientPublicKey for an application. When a machine-to-machine (M2M) client uses the PRIVATE_KEY_JWT method to request the token endpoint, this public key is used by the M2M authorization server to verify the assertion carried in the request.
     *
     * @param request - CreateClientPublicKeyRequest
     *
     * @returns CreateClientPublicKeyResponse
     *
     * @param CreateClientPublicKeyRequest $request
     *
     * @return CreateClientPublicKeyResponse
     */
    public function createClientPublicKey($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createClientPublicKeyWithOptions($request, $runtime);
    }

    /**
     * Creates a cloud account resource under a specified EIAM instance.
     *
     * @remarks
     * <props="china">**Before calling this operation, make sure that you fully understand the billing methods and [pricing](https://www.aliyun.com/price/product#/ecs/detail) of IDaaS EIAM.**
     * <props="intl">**Before calling this operation, make sure that you fully understand the billing methods of IDaaS EIAM.**
     *
     * @param request - CreateCloudAccountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateCloudAccountResponse
     *
     * @param CreateCloudAccountRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return CreateCloudAccountResponse
     */
    public function createCloudAccountWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->cloudAccountExternalId) {
            @$query['CloudAccountExternalId'] = $request->cloudAccountExternalId;
        }

        if (null !== $request->cloudAccountName) {
            @$query['CloudAccountName'] = $request->cloudAccountName;
        }

        if (null !== $request->cloudAccountProviderName) {
            @$query['CloudAccountProviderName'] = $request->cloudAccountProviderName;
        }

        if (null !== $request->cloudAccountSite) {
            @$query['CloudAccountSite'] = $request->cloudAccountSite;
        }

        if (null !== $request->cloudAccountVendorType) {
            @$query['CloudAccountVendorType'] = $request->cloudAccountVendorType;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateCloudAccount',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateCloudAccountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a cloud account resource under a specified EIAM instance.
     *
     * @remarks
     * <props="china">**Before calling this operation, make sure that you fully understand the billing methods and [pricing](https://www.aliyun.com/price/product#/ecs/detail) of IDaaS EIAM.**
     * <props="intl">**Before calling this operation, make sure that you fully understand the billing methods of IDaaS EIAM.**
     *
     * @param request - CreateCloudAccountRequest
     *
     * @returns CreateCloudAccountResponse
     *
     * @param CreateCloudAccountRequest $request
     *
     * @return CreateCloudAccountResponse
     */
    public function createCloudAccount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createCloudAccountWithOptions($request, $runtime);
    }

    /**
     * Creates a cloud role resource under a specified cloud account resource.
     *
     * @param request - CreateCloudAccountRoleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateCloudAccountRoleResponse
     *
     * @param CreateCloudAccountRoleRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return CreateCloudAccountRoleResponse
     */
    public function createCloudAccountRoleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->cloudAccountId) {
            @$query['CloudAccountId'] = $request->cloudAccountId;
        }

        if (null !== $request->cloudAccountRoleName) {
            @$query['CloudAccountRoleName'] = $request->cloudAccountRoleName;
        }

        if (null !== $request->cloudAccountRoleType) {
            @$query['CloudAccountRoleType'] = $request->cloudAccountRoleType;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateCloudAccountRole',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateCloudAccountRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a cloud role resource under a specified cloud account resource.
     *
     * @param request - CreateCloudAccountRoleRequest
     *
     * @returns CreateCloudAccountRoleResponse
     *
     * @param CreateCloudAccountRoleRequest $request
     *
     * @return CreateCloudAccountRoleResponse
     */
    public function createCloudAccountRole($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createCloudAccountRoleWithOptions($request, $runtime);
    }

    /**
     * Creates a permission template.
     *
     * @param request - CreateCloudPermissionTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateCloudPermissionTemplateResponse
     *
     * @param CreateCloudPermissionTemplateRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return CreateCloudPermissionTemplateResponse
     */
    public function createCloudPermissionTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->allowRequest) {
            @$query['AllowRequest'] = $request->allowRequest;
        }

        if (null !== $request->applicableScope) {
            @$query['ApplicableScope'] = $request->applicableScope;
        }

        if (null !== $request->approvalExemptStatus) {
            @$query['ApprovalExemptStatus'] = $request->approvalExemptStatus;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->cloudAccountId) {
            @$query['CloudAccountId'] = $request->cloudAccountId;
        }

        if (null !== $request->cloudAccountResources) {
            @$query['CloudAccountResources'] = $request->cloudAccountResources;
        }

        if (null !== $request->cloudPermissionTemplateName) {
            @$query['CloudPermissionTemplateName'] = $request->cloudPermissionTemplateName;
        }

        if (null !== $request->cloudPermissionTemplateUsageType) {
            @$query['CloudPermissionTemplateUsageType'] = $request->cloudPermissionTemplateUsageType;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->permissionEntityType) {
            @$query['PermissionEntityType'] = $request->permissionEntityType;
        }

        if (null !== $request->roleMaxSessionDurationSeconds) {
            @$query['RoleMaxSessionDurationSeconds'] = $request->roleMaxSessionDurationSeconds;
        }

        if (null !== $request->stsTokenDefaultDurationSeconds) {
            @$query['StsTokenDefaultDurationSeconds'] = $request->stsTokenDefaultDurationSeconds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateCloudPermissionTemplate',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateCloudPermissionTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a permission template.
     *
     * @param request - CreateCloudPermissionTemplateRequest
     *
     * @returns CreateCloudPermissionTemplateResponse
     *
     * @param CreateCloudPermissionTemplateRequest $request
     *
     * @return CreateCloudPermissionTemplateResponse
     */
    public function createCloudPermissionTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createCloudPermissionTemplateWithOptions($request, $runtime);
    }

    /**
     * Creates a conditional access policy.
     *
     * @remarks
     * Creates a conditional access policy.
     *
     * @param request - CreateConditionalAccessPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateConditionalAccessPolicyResponse
     *
     * @param CreateConditionalAccessPolicyRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return CreateConditionalAccessPolicyResponse
     */
    public function createConditionalAccessPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->conditionalAccessPolicyName) {
            @$query['ConditionalAccessPolicyName'] = $request->conditionalAccessPolicyName;
        }

        if (null !== $request->conditionalAccessPolicyType) {
            @$query['ConditionalAccessPolicyType'] = $request->conditionalAccessPolicyType;
        }

        if (null !== $request->conditionsConfig) {
            @$query['ConditionsConfig'] = $request->conditionsConfig;
        }

        if (null !== $request->decisionConfig) {
            @$query['DecisionConfig'] = $request->decisionConfig;
        }

        if (null !== $request->decisionType) {
            @$query['DecisionType'] = $request->decisionType;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->evaluateAt) {
            @$query['EvaluateAt'] = $request->evaluateAt;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->priority) {
            @$query['Priority'] = $request->priority;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateConditionalAccessPolicy',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateConditionalAccessPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a conditional access policy.
     *
     * @remarks
     * Creates a conditional access policy.
     *
     * @param request - CreateConditionalAccessPolicyRequest
     *
     * @returns CreateConditionalAccessPolicyResponse
     *
     * @param CreateConditionalAccessPolicyRequest $request
     *
     * @return CreateConditionalAccessPolicyResponse
     */
    public function createConditionalAccessPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createConditionalAccessPolicyWithOptions($request, $runtime);
    }

    /**
     * Creates a credential resource in a specified EIAM instance.
     *
     * @param request - CreateCredentialRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateCredentialResponse
     *
     * @param CreateCredentialRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return CreateCredentialResponse
     */
    public function createCredentialWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->credentialContent) {
            @$query['CredentialContent'] = $request->credentialContent;
        }

        if (null !== $request->credentialExternalId) {
            @$query['CredentialExternalId'] = $request->credentialExternalId;
        }

        if (null !== $request->credentialIdentifier) {
            @$query['CredentialIdentifier'] = $request->credentialIdentifier;
        }

        if (null !== $request->credentialName) {
            @$query['CredentialName'] = $request->credentialName;
        }

        if (null !== $request->credentialScenarioLabel) {
            @$query['CredentialScenarioLabel'] = $request->credentialScenarioLabel;
        }

        if (null !== $request->credentialSharingScope) {
            @$query['CredentialSharingScope'] = $request->credentialSharingScope;
        }

        if (null !== $request->credentialSubjectId) {
            @$query['CredentialSubjectId'] = $request->credentialSubjectId;
        }

        if (null !== $request->credentialSubjectType) {
            @$query['CredentialSubjectType'] = $request->credentialSubjectType;
        }

        if (null !== $request->credentialType) {
            @$query['CredentialType'] = $request->credentialType;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->exclusiveUserId) {
            @$query['ExclusiveUserId'] = $request->exclusiveUserId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateCredential',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateCredentialResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a credential resource in a specified EIAM instance.
     *
     * @param request - CreateCredentialRequest
     *
     * @returns CreateCredentialResponse
     *
     * @param CreateCredentialRequest $request
     *
     * @return CreateCredentialResponse
     */
    public function createCredential($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createCredentialWithOptions($request, $runtime);
    }

    /**
     * Creates a credential provider.
     *
     * @param request - CreateCredentialProviderRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateCredentialProviderResponse
     *
     * @param CreateCredentialProviderRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return CreateCredentialProviderResponse
     */
    public function createCredentialProviderWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->credentialProviderConfig) {
            @$query['CredentialProviderConfig'] = $request->credentialProviderConfig;
        }

        if (null !== $request->credentialProviderIdentifier) {
            @$query['CredentialProviderIdentifier'] = $request->credentialProviderIdentifier;
        }

        if (null !== $request->credentialProviderName) {
            @$query['CredentialProviderName'] = $request->credentialProviderName;
        }

        if (null !== $request->credentialProviderType) {
            @$query['CredentialProviderType'] = $request->credentialProviderType;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateCredentialProvider',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateCredentialProviderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a credential provider.
     *
     * @param request - CreateCredentialProviderRequest
     *
     * @returns CreateCredentialProviderResponse
     *
     * @param CreateCredentialProviderRequest $request
     *
     * @return CreateCredentialProviderResponse
     */
    public function createCredentialProvider($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createCredentialProviderWithOptions($request, $runtime);
    }

    /**
     * Creates an extended field.
     *
     * @param request - CreateCustomFieldRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateCustomFieldResponse
     *
     * @param CreateCustomFieldRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return CreateCustomFieldResponse
     */
    public function createCustomFieldWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->defaultValue) {
            @$query['DefaultValue'] = $request->defaultValue;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->encrypted) {
            @$query['Encrypted'] = $request->encrypted;
        }

        if (null !== $request->entityType) {
            @$query['EntityType'] = $request->entityType;
        }

        if (null !== $request->fieldDataConfig) {
            @$query['FieldDataConfig'] = $request->fieldDataConfig;
        }

        if (null !== $request->fieldDataType) {
            @$query['FieldDataType'] = $request->fieldDataType;
        }

        if (null !== $request->fieldDisplayName) {
            @$query['FieldDisplayName'] = $request->fieldDisplayName;
        }

        if (null !== $request->fieldDisplayType) {
            @$query['FieldDisplayType'] = $request->fieldDisplayType;
        }

        if (null !== $request->fieldName) {
            @$query['FieldName'] = $request->fieldName;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->required) {
            @$query['Required'] = $request->required;
        }

        if (null !== $request->unique) {
            @$query['Unique'] = $request->unique;
        }

        if (null !== $request->userPermission) {
            @$query['UserPermission'] = $request->userPermission;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateCustomField',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateCustomFieldResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an extended field.
     *
     * @param request - CreateCustomFieldRequest
     *
     * @returns CreateCustomFieldResponse
     *
     * @param CreateCustomFieldRequest $request
     *
     * @return CreateCustomFieldResponse
     */
    public function createCustomField($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createCustomFieldWithOptions($request, $runtime);
    }

    /**
     * Creates a custom privacy policy.
     *
     * @param request - CreateCustomPrivacyPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateCustomPrivacyPolicyResponse
     *
     * @param CreateCustomPrivacyPolicyRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return CreateCustomPrivacyPolicyResponse
     */
    public function createCustomPrivacyPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->customPrivacyPolicyContents) {
            @$query['CustomPrivacyPolicyContents'] = $request->customPrivacyPolicyContents;
        }

        if (null !== $request->customPrivacyPolicyName) {
            @$query['CustomPrivacyPolicyName'] = $request->customPrivacyPolicyName;
        }

        if (null !== $request->defaultLanguageCode) {
            @$query['DefaultLanguageCode'] = $request->defaultLanguageCode;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->userConsentType) {
            @$query['UserConsentType'] = $request->userConsentType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateCustomPrivacyPolicy',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateCustomPrivacyPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a custom privacy policy.
     *
     * @param request - CreateCustomPrivacyPolicyRequest
     *
     * @returns CreateCustomPrivacyPolicyResponse
     *
     * @param CreateCustomPrivacyPolicyRequest $request
     *
     * @return CreateCustomPrivacyPolicyResponse
     */
    public function createCustomPrivacyPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createCustomPrivacyPolicyWithOptions($request, $runtime);
    }

    /**
     * Creates a custom domain name for an EIAM (Entity and Identity Access Management) instance.
     *
     * @param request - CreateDomainRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDomainResponse
     *
     * @param CreateDomainRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return CreateDomainResponse
     */
    public function createDomainWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->domain) {
            @$query['Domain'] = $request->domain;
        }

        if (null !== $request->filing) {
            @$query['Filing'] = $request->filing;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateDomain',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDomainResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a custom domain name for an EIAM (Entity and Identity Access Management) instance.
     *
     * @param request - CreateDomainRequest
     *
     * @returns CreateDomainResponse
     *
     * @param CreateDomainRequest $request
     *
     * @return CreateDomainResponse
     */
    public function createDomain($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDomainWithOptions($request, $runtime);
    }

    /**
     * Creates a proxy token for a domain name of an Employee Identity and Access Management (EIAM) instance.
     *
     * @param request - CreateDomainProxyTokenRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDomainProxyTokenResponse
     *
     * @param CreateDomainProxyTokenRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return CreateDomainProxyTokenResponse
     */
    public function createDomainProxyTokenWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->domainId) {
            @$query['DomainId'] = $request->domainId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateDomainProxyToken',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDomainProxyTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a proxy token for a domain name of an Employee Identity and Access Management (EIAM) instance.
     *
     * @param request - CreateDomainProxyTokenRequest
     *
     * @returns CreateDomainProxyTokenResponse
     *
     * @param CreateDomainProxyTokenRequest $request
     *
     * @return CreateDomainProxyTokenResponse
     */
    public function createDomainProxyToken($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDomainProxyTokenWithOptions($request, $runtime);
    }

    /**
     * Creates a federated trust source.
     *
     * @param request - CreateFederatedCredentialProviderRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateFederatedCredentialProviderResponse
     *
     * @param CreateFederatedCredentialProviderRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return CreateFederatedCredentialProviderResponse
     */
    public function createFederatedCredentialProviderWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cloudIdPProviderConfig) {
            @$query['CloudIdPProviderConfig'] = $request->cloudIdPProviderConfig;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->federatedCredentialProviderName) {
            @$query['FederatedCredentialProviderName'] = $request->federatedCredentialProviderName;
        }

        if (null !== $request->federatedCredentialProviderType) {
            @$query['FederatedCredentialProviderType'] = $request->federatedCredentialProviderType;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->networkAccessEndpointId) {
            @$query['NetworkAccessEndpointId'] = $request->networkAccessEndpointId;
        }

        if (null !== $request->oidcProviderConfig) {
            @$query['OidcProviderConfig'] = $request->oidcProviderConfig;
        }

        if (null !== $request->pkcs7ProviderConfig) {
            @$query['Pkcs7ProviderConfig'] = $request->pkcs7ProviderConfig;
        }

        if (null !== $request->privateCaProviderConfig) {
            @$query['PrivateCaProviderConfig'] = $request->privateCaProviderConfig;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateFederatedCredentialProvider',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateFederatedCredentialProviderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a federated trust source.
     *
     * @param request - CreateFederatedCredentialProviderRequest
     *
     * @returns CreateFederatedCredentialProviderResponse
     *
     * @param CreateFederatedCredentialProviderRequest $request
     *
     * @return CreateFederatedCredentialProviderResponse
     */
    public function createFederatedCredentialProvider($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createFederatedCredentialProviderWithOptions($request, $runtime);
    }

    /**
     * Create an EIAM account group.
     *
     * @param request - CreateGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateGroupResponse
     *
     * @param CreateGroupRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return CreateGroupResponse
     */
    public function createGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->groupExternalId) {
            @$query['GroupExternalId'] = $request->groupExternalId;
        }

        if (null !== $request->groupName) {
            @$query['GroupName'] = $request->groupName;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateGroup',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Create an EIAM account group.
     *
     * @param request - CreateGroupRequest
     *
     * @returns CreateGroupResponse
     *
     * @param CreateGroupRequest $request
     *
     * @return CreateGroupResponse
     */
    public function createGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createGroupWithOptions($request, $runtime);
    }

    /**
     * Creates an identity provider.
     *
     * @param request - CreateIdentityProviderRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateIdentityProviderResponse
     *
     * @param CreateIdentityProviderRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return CreateIdentityProviderResponse
     */
    public function createIdentityProviderWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authnConfig) {
            @$query['AuthnConfig'] = $request->authnConfig;
        }

        if (null !== $request->autoCreateUserConfig) {
            @$query['AutoCreateUserConfig'] = $request->autoCreateUserConfig;
        }

        if (null !== $request->autoUpdateUserConfig) {
            @$query['AutoUpdateUserConfig'] = $request->autoUpdateUserConfig;
        }

        if (null !== $request->bindingConfig) {
            @$query['BindingConfig'] = $request->bindingConfig;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dingtalkAppConfig) {
            @$query['DingtalkAppConfig'] = $request->dingtalkAppConfig;
        }

        if (null !== $request->identityProviderName) {
            @$query['IdentityProviderName'] = $request->identityProviderName;
        }

        if (null !== $request->identityProviderType) {
            @$query['IdentityProviderType'] = $request->identityProviderType;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->larkConfig) {
            @$query['LarkConfig'] = $request->larkConfig;
        }

        if (null !== $request->ldapConfig) {
            @$query['LdapConfig'] = $request->ldapConfig;
        }

        if (null !== $request->logoUrl) {
            @$query['LogoUrl'] = $request->logoUrl;
        }

        if (null !== $request->networkAccessEndpointId) {
            @$query['NetworkAccessEndpointId'] = $request->networkAccessEndpointId;
        }

        if (null !== $request->oidcConfig) {
            @$query['OidcConfig'] = $request->oidcConfig;
        }

        if (null !== $request->samlConfig) {
            @$query['SamlConfig'] = $request->samlConfig;
        }

        if (null !== $request->udPullConfig) {
            @$query['UdPullConfig'] = $request->udPullConfig;
        }

        if (null !== $request->udPushConfig) {
            @$query['UdPushConfig'] = $request->udPushConfig;
        }

        if (null !== $request->weComConfig) {
            @$query['WeComConfig'] = $request->weComConfig;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateIdentityProvider',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateIdentityProviderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an identity provider.
     *
     * @param request - CreateIdentityProviderRequest
     *
     * @returns CreateIdentityProviderResponse
     *
     * @param CreateIdentityProviderRequest $request
     *
     * @return CreateIdentityProviderResponse
     */
    public function createIdentityProvider($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createIdentityProviderWithOptions($request, $runtime);
    }

    /**
     * Creates an IdP status check job.
     *
     * @param request - CreateIdentityProviderStatusCheckJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateIdentityProviderStatusCheckJobResponse
     *
     * @param CreateIdentityProviderStatusCheckJobRequest $request
     * @param RuntimeOptions                              $runtime
     *
     * @return CreateIdentityProviderStatusCheckJobResponse
     */
    public function createIdentityProviderStatusCheckJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->identityProviderId) {
            @$query['IdentityProviderId'] = $request->identityProviderId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateIdentityProviderStatusCheckJob',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateIdentityProviderStatusCheckJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an IdP status check job.
     *
     * @param request - CreateIdentityProviderStatusCheckJobRequest
     *
     * @returns CreateIdentityProviderStatusCheckJobResponse
     *
     * @param CreateIdentityProviderStatusCheckJobRequest $request
     *
     * @return CreateIdentityProviderStatusCheckJobResponse
     */
    public function createIdentityProviderStatusCheckJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createIdentityProviderStatusCheckJobWithOptions($request, $runtime);
    }

    /**
     * Creates an instance. All EIAM product capabilities are provided based on instances.
     *
     * @param request - CreateInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateInstanceResponse
     *
     * @param CreateInstanceRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return CreateInstanceResponse
     */
    public function createInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateInstance',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an instance. All EIAM product capabilities are provided based on instances.
     *
     * @param request - CreateInstanceRequest
     *
     * @returns CreateInstanceResponse
     *
     * @param CreateInstanceRequest $request
     *
     * @return CreateInstanceResponse
     */
    public function createInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createInstanceWithOptions($request, $runtime);
    }

    /**
     * Creates a trial license for an instance.
     *
     * @param request - CreateInstanceTrialLicenseRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateInstanceTrialLicenseResponse
     *
     * @param CreateInstanceTrialLicenseRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return CreateInstanceTrialLicenseResponse
     */
    public function createInstanceTrialLicenseWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateInstanceTrialLicense',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateInstanceTrialLicenseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a trial license for an instance.
     *
     * @param request - CreateInstanceTrialLicenseRequest
     *
     * @returns CreateInstanceTrialLicenseResponse
     *
     * @param CreateInstanceTrialLicenseRequest $request
     *
     * @return CreateInstanceTrialLicenseResponse
     */
    public function createInstanceTrialLicense($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createInstanceTrialLicenseWithOptions($request, $runtime);
    }

    /**
     * Creates a dedicated network endpoint.
     *
     * @param request - CreateNetworkAccessEndpointRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateNetworkAccessEndpointResponse
     *
     * @param CreateNetworkAccessEndpointRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return CreateNetworkAccessEndpointResponse
     */
    public function createNetworkAccessEndpointWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->networkAccessEndpointName) {
            @$query['NetworkAccessEndpointName'] = $request->networkAccessEndpointName;
        }

        if (null !== $request->vSwitchIds) {
            @$query['VSwitchIds'] = $request->vSwitchIds;
        }

        if (null !== $request->vpcId) {
            @$query['VpcId'] = $request->vpcId;
        }

        if (null !== $request->vpcRegionId) {
            @$query['VpcRegionId'] = $request->vpcRegionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateNetworkAccessEndpoint',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateNetworkAccessEndpointResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a dedicated network endpoint.
     *
     * @param request - CreateNetworkAccessEndpointRequest
     *
     * @returns CreateNetworkAccessEndpointResponse
     *
     * @param CreateNetworkAccessEndpointRequest $request
     *
     * @return CreateNetworkAccessEndpointResponse
     */
    public function createNetworkAccessEndpoint($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createNetworkAccessEndpointWithOptions($request, $runtime);
    }

    /**
     * Creates a network zone object.
     *
     * @param request - CreateNetworkZoneRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateNetworkZoneResponse
     *
     * @param CreateNetworkZoneRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return CreateNetworkZoneResponse
     */
    public function createNetworkZoneWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->ipv4Cidrs) {
            @$query['Ipv4Cidrs'] = $request->ipv4Cidrs;
        }

        if (null !== $request->ipv6Cidrs) {
            @$query['Ipv6Cidrs'] = $request->ipv6Cidrs;
        }

        if (null !== $request->networkZoneName) {
            @$query['NetworkZoneName'] = $request->networkZoneName;
        }

        if (null !== $request->networkZoneType) {
            @$query['NetworkZoneType'] = $request->networkZoneType;
        }

        if (null !== $request->vpcId) {
            @$query['VpcId'] = $request->vpcId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateNetworkZone',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateNetworkZoneResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a network zone object.
     *
     * @param request - CreateNetworkZoneRequest
     *
     * @returns CreateNetworkZoneResponse
     *
     * @param CreateNetworkZoneRequest $request
     *
     * @return CreateNetworkZoneResponse
     */
    public function createNetworkZone($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createNetworkZoneWithOptions($request, $runtime);
    }

    /**
     * Creates an EIAM organization under a specified organization.
     *
     * @param request - CreateOrganizationalUnitRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateOrganizationalUnitResponse
     *
     * @param CreateOrganizationalUnitRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return CreateOrganizationalUnitResponse
     */
    public function createOrganizationalUnitWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->organizationalUnitExternalId) {
            @$query['OrganizationalUnitExternalId'] = $request->organizationalUnitExternalId;
        }

        if (null !== $request->organizationalUnitName) {
            @$query['OrganizationalUnitName'] = $request->organizationalUnitName;
        }

        if (null !== $request->parentId) {
            @$query['ParentId'] = $request->parentId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateOrganizationalUnit',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateOrganizationalUnitResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an EIAM organization under a specified organization.
     *
     * @param request - CreateOrganizationalUnitRequest
     *
     * @returns CreateOrganizationalUnitResponse
     *
     * @param CreateOrganizationalUnitRequest $request
     *
     * @return CreateOrganizationalUnitResponse
     */
    public function createOrganizationalUnit($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createOrganizationalUnitWithOptions($request, $runtime);
    }

    /**
     * Creates a scope permission under the specified resource server.
     *
     * @param request - CreateResourceServerScopeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateResourceServerScopeResponse
     *
     * @param CreateResourceServerScopeRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return CreateResourceServerScopeResponse
     */
    public function createResourceServerScopeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->authorizationType) {
            @$query['AuthorizationType'] = $request->authorizationType;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->resourceServerScopeName) {
            @$query['ResourceServerScopeName'] = $request->resourceServerScopeName;
        }

        if (null !== $request->resourceServerScopeType) {
            @$query['ResourceServerScopeType'] = $request->resourceServerScopeType;
        }

        if (null !== $request->resourceServerScopeValue) {
            @$query['ResourceServerScopeValue'] = $request->resourceServerScopeValue;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateResourceServerScope',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateResourceServerScopeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a scope permission under the specified resource server.
     *
     * @param request - CreateResourceServerScopeRequest
     *
     * @returns CreateResourceServerScopeResponse
     *
     * @param CreateResourceServerScopeRequest $request
     *
     * @return CreateResourceServerScopeResponse
     */
    public function createResourceServerScope($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createResourceServerScopeWithOptions($request, $runtime);
    }

    /**
     * Creates a trusted origin.
     *
     * @param request - CreateTrustedOriginRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateTrustedOriginResponse
     *
     * @param CreateTrustedOriginRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return CreateTrustedOriginResponse
     */
    public function createTrustedOriginWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->origin) {
            @$query['Origin'] = $request->origin;
        }

        if (null !== $request->trustOriginName) {
            @$query['TrustOriginName'] = $request->trustOriginName;
        }

        if (null !== $request->trustedOriginScene) {
            @$query['TrustedOriginScene'] = $request->trustedOriginScene;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateTrustedOrigin',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateTrustedOriginResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a trusted origin.
     *
     * @param request - CreateTrustedOriginRequest
     *
     * @returns CreateTrustedOriginResponse
     *
     * @param CreateTrustedOriginRequest $request
     *
     * @return CreateTrustedOriginResponse
     */
    public function createTrustedOrigin($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createTrustedOriginWithOptions($request, $runtime);
    }

    /**
     * Creates an EIAM account under a specified EIAM instance.
     *
     * @param request - CreateUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateUserResponse
     *
     * @param CreateUserRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return CreateUserResponse
     */
    public function createUserWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->customFields) {
            @$query['CustomFields'] = $request->customFields;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$query['DisplayName'] = $request->displayName;
        }

        if (null !== $request->email) {
            @$query['Email'] = $request->email;
        }

        if (null !== $request->emailVerified) {
            @$query['EmailVerified'] = $request->emailVerified;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->organizationalUnitIds) {
            @$query['OrganizationalUnitIds'] = $request->organizationalUnitIds;
        }

        if (null !== $request->password) {
            @$query['Password'] = $request->password;
        }

        if (null !== $request->passwordInitializationConfig) {
            @$query['PasswordInitializationConfig'] = $request->passwordInitializationConfig;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->phoneNumberVerified) {
            @$query['PhoneNumberVerified'] = $request->phoneNumberVerified;
        }

        if (null !== $request->phoneRegion) {
            @$query['PhoneRegion'] = $request->phoneRegion;
        }

        if (null !== $request->primaryOrganizationalUnitId) {
            @$query['PrimaryOrganizationalUnitId'] = $request->primaryOrganizationalUnitId;
        }

        if (null !== $request->userExternalId) {
            @$query['UserExternalId'] = $request->userExternalId;
        }

        if (null !== $request->username) {
            @$query['Username'] = $request->username;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateUser',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an EIAM account under a specified EIAM instance.
     *
     * @param request - CreateUserRequest
     *
     * @returns CreateUserResponse
     *
     * @param CreateUserRequest $request
     *
     * @return CreateUserResponse
     */
    public function createUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createUserWithOptions($request, $runtime);
    }

    /**
     * Removes privileged access hosting for a cloud account.
     *
     * @param request - DeactivateCloudAccountPrivilegeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeactivateCloudAccountPrivilegeResponse
     *
     * @param DeactivateCloudAccountPrivilegeRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return DeactivateCloudAccountPrivilegeResponse
     */
    public function deactivateCloudAccountPrivilegeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->cloudAccountId) {
            @$query['CloudAccountId'] = $request->cloudAccountId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeactivateCloudAccountPrivilege',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeactivateCloudAccountPrivilegeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes privileged access hosting for a cloud account.
     *
     * @param request - DeactivateCloudAccountPrivilegeRequest
     *
     * @returns DeactivateCloudAccountPrivilegeResponse
     *
     * @param DeactivateCloudAccountPrivilegeRequest $request
     *
     * @return DeactivateCloudAccountPrivilegeResponse
     */
    public function deactivateCloudAccountPrivilege($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deactivateCloudAccountPrivilegeWithOptions($request, $runtime);
    }

    /**
     * Deletes an EIAM application resource.
     *
     * @remarks
     * Before deleting a specified EIAM application, make sure the application is no longer in use. After the application is deleted, all configuration data is permanently deleted and cannot be recovered.
     *
     * @param request - DeleteApplicationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteApplicationResponse
     *
     * @param DeleteApplicationRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteApplicationResponse
     */
    public function deleteApplicationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteApplication',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteApplicationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an EIAM application resource.
     *
     * @remarks
     * Before deleting a specified EIAM application, make sure the application is no longer in use. After the application is deleted, all configuration data is permanently deleted and cannot be recovered.
     *
     * @param request - DeleteApplicationRequest
     *
     * @returns DeleteApplicationResponse
     *
     * @param DeleteApplicationRequest $request
     *
     * @return DeleteApplicationResponse
     */
    public function deleteApplication($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteApplicationWithOptions($request, $runtime);
    }

    /**
     * Deletes a client secret for an EIAM application.
     *
     * @param request - DeleteApplicationClientSecretRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteApplicationClientSecretResponse
     *
     * @param DeleteApplicationClientSecretRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return DeleteApplicationClientSecretResponse
     */
    public function deleteApplicationClientSecretWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->secretId) {
            @$query['SecretId'] = $request->secretId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteApplicationClientSecret',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteApplicationClientSecretResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a client secret for an EIAM application.
     *
     * @param request - DeleteApplicationClientSecretRequest
     *
     * @returns DeleteApplicationClientSecretResponse
     *
     * @param DeleteApplicationClientSecretRequest $request
     *
     * @return DeleteApplicationClientSecretResponse
     */
    public function deleteApplicationClientSecret($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteApplicationClientSecretWithOptions($request, $runtime);
    }

    /**
     * Deletes a federated identity credential for an application.
     *
     * @param request - DeleteApplicationFederatedCredentialRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteApplicationFederatedCredentialResponse
     *
     * @param DeleteApplicationFederatedCredentialRequest $request
     * @param RuntimeOptions                              $runtime
     *
     * @return DeleteApplicationFederatedCredentialResponse
     */
    public function deleteApplicationFederatedCredentialWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationFederatedCredentialId) {
            @$query['ApplicationFederatedCredentialId'] = $request->applicationFederatedCredentialId;
        }

        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteApplicationFederatedCredential',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteApplicationFederatedCredentialResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a federated identity credential for an application.
     *
     * @param request - DeleteApplicationFederatedCredentialRequest
     *
     * @returns DeleteApplicationFederatedCredentialResponse
     *
     * @param DeleteApplicationFederatedCredentialRequest $request
     *
     * @return DeleteApplicationFederatedCredentialResponse
     */
    public function deleteApplicationFederatedCredential($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteApplicationFederatedCredentialWithOptions($request, $runtime);
    }

    /**
     * Deletes an application role.
     *
     * @param request - DeleteApplicationRoleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteApplicationRoleResponse
     *
     * @param DeleteApplicationRoleRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DeleteApplicationRoleResponse
     */
    public function deleteApplicationRoleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->applicationRoleId) {
            @$query['ApplicationRoleId'] = $request->applicationRoleId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteApplicationRole',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteApplicationRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an application role.
     *
     * @param request - DeleteApplicationRoleRequest
     *
     * @returns DeleteApplicationRoleResponse
     *
     * @param DeleteApplicationRoleRequest $request
     *
     * @return DeleteApplicationRoleResponse
     */
    public function deleteApplicationRole($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteApplicationRoleWithOptions($request, $runtime);
    }

    /**
     * Deletes an application token.
     *
     * @param request - DeleteApplicationTokenRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteApplicationTokenResponse
     *
     * @param DeleteApplicationTokenRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DeleteApplicationTokenResponse
     */
    public function deleteApplicationTokenWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->applicationTokenId) {
            @$query['ApplicationTokenId'] = $request->applicationTokenId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteApplicationToken',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteApplicationTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an application token.
     *
     * @param request - DeleteApplicationTokenRequest
     *
     * @returns DeleteApplicationTokenResponse
     *
     * @param DeleteApplicationTokenRequest $request
     *
     * @return DeleteApplicationTokenResponse
     */
    public function deleteApplicationToken($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteApplicationTokenWithOptions($request, $runtime);
    }

    /**
     * Deletes an authorization resource.
     *
     * @param request - DeleteAuthorizationResourceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAuthorizationResourceResponse
     *
     * @param DeleteAuthorizationResourceRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DeleteAuthorizationResourceResponse
     */
    public function deleteAuthorizationResourceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authorizationResourceId) {
            @$query['AuthorizationResourceId'] = $request->authorizationResourceId;
        }

        if (null !== $request->authorizationRuleId) {
            @$query['AuthorizationRuleId'] = $request->authorizationRuleId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteAuthorizationResource',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteAuthorizationResourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an authorization resource.
     *
     * @param request - DeleteAuthorizationResourceRequest
     *
     * @returns DeleteAuthorizationResourceResponse
     *
     * @param DeleteAuthorizationResourceRequest $request
     *
     * @return DeleteAuthorizationResourceResponse
     */
    public function deleteAuthorizationResource($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteAuthorizationResourceWithOptions($request, $runtime);
    }

    /**
     * Deletes an authorization rule. An authorization rule can be deleted only when it is disabled.
     *
     * @param request - DeleteAuthorizationRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAuthorizationRuleResponse
     *
     * @param DeleteAuthorizationRuleRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DeleteAuthorizationRuleResponse
     */
    public function deleteAuthorizationRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authorizationRuleId) {
            @$query['AuthorizationRuleId'] = $request->authorizationRuleId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteAuthorizationRule',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteAuthorizationRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an authorization rule. An authorization rule can be deleted only when it is disabled.
     *
     * @param request - DeleteAuthorizationRuleRequest
     *
     * @returns DeleteAuthorizationRuleResponse
     *
     * @param DeleteAuthorizationRuleRequest $request
     *
     * @return DeleteAuthorizationRuleResponse
     */
    public function deleteAuthorizationRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteAuthorizationRuleWithOptions($request, $runtime);
    }

    /**
     * Deletes a brand.
     *
     * @param request - DeleteBrandRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteBrandResponse
     *
     * @param DeleteBrandRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return DeleteBrandResponse
     */
    public function deleteBrandWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->brandId) {
            @$query['BrandId'] = $request->brandId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteBrand',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteBrandResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a brand.
     *
     * @param request - DeleteBrandRequest
     *
     * @returns DeleteBrandResponse
     *
     * @param DeleteBrandRequest $request
     *
     * @return DeleteBrandResponse
     */
    public function deleteBrand($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteBrandWithOptions($request, $runtime);
    }

    /**
     * Deletes a specified application ClientPublicKey.
     *
     * @param request - DeleteClientPublicKeyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteClientPublicKeyResponse
     *
     * @param DeleteClientPublicKeyRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DeleteClientPublicKeyResponse
     */
    public function deleteClientPublicKeyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->clientPublicKeyId) {
            @$query['ClientPublicKeyId'] = $request->clientPublicKeyId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteClientPublicKey',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteClientPublicKeyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a specified application ClientPublicKey.
     *
     * @param request - DeleteClientPublicKeyRequest
     *
     * @returns DeleteClientPublicKeyResponse
     *
     * @param DeleteClientPublicKeyRequest $request
     *
     * @return DeleteClientPublicKeyResponse
     */
    public function deleteClientPublicKey($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteClientPublicKeyWithOptions($request, $runtime);
    }

    /**
     * Deletes a cloud account resource.
     *
     * @param request - DeleteCloudAccountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteCloudAccountResponse
     *
     * @param DeleteCloudAccountRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DeleteCloudAccountResponse
     */
    public function deleteCloudAccountWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cloudAccountId) {
            @$query['CloudAccountId'] = $request->cloudAccountId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteCloudAccount',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteCloudAccountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a cloud account resource.
     *
     * @param request - DeleteCloudAccountRequest
     *
     * @returns DeleteCloudAccountResponse
     *
     * @param DeleteCloudAccountRequest $request
     *
     * @return DeleteCloudAccountResponse
     */
    public function deleteCloudAccount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteCloudAccountWithOptions($request, $runtime);
    }

    /**
     * Deletes a cloud role resource under a specified cloud account resource.
     *
     * @remarks
     * Before deleting a specified cloud role, ensure that the cloud role is disabled. After the cloud role is deleted, all data related to the cloud role is deleted and cannot be recovered.
     *
     * @param request - DeleteCloudAccountRoleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteCloudAccountRoleResponse
     *
     * @param DeleteCloudAccountRoleRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DeleteCloudAccountRoleResponse
     */
    public function deleteCloudAccountRoleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cloudAccountId) {
            @$query['CloudAccountId'] = $request->cloudAccountId;
        }

        if (null !== $request->cloudAccountRoleId) {
            @$query['CloudAccountRoleId'] = $request->cloudAccountRoleId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteCloudAccountRole',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteCloudAccountRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a cloud role resource under a specified cloud account resource.
     *
     * @remarks
     * Before deleting a specified cloud role, ensure that the cloud role is disabled. After the cloud role is deleted, all data related to the cloud role is deleted and cannot be recovered.
     *
     * @param request - DeleteCloudAccountRoleRequest
     *
     * @returns DeleteCloudAccountRoleResponse
     *
     * @param DeleteCloudAccountRoleRequest $request
     *
     * @return DeleteCloudAccountRoleResponse
     */
    public function deleteCloudAccountRole($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteCloudAccountRoleWithOptions($request, $runtime);
    }

    /**
     * Deletes a permission template.
     *
     * @param request - DeleteCloudPermissionTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteCloudPermissionTemplateResponse
     *
     * @param DeleteCloudPermissionTemplateRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return DeleteCloudPermissionTemplateResponse
     */
    public function deleteCloudPermissionTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cloudAccountId) {
            @$query['CloudAccountId'] = $request->cloudAccountId;
        }

        if (null !== $request->cloudPermissionTemplateId) {
            @$query['CloudPermissionTemplateId'] = $request->cloudPermissionTemplateId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteCloudPermissionTemplate',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteCloudPermissionTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a permission template.
     *
     * @param request - DeleteCloudPermissionTemplateRequest
     *
     * @returns DeleteCloudPermissionTemplateResponse
     *
     * @param DeleteCloudPermissionTemplateRequest $request
     *
     * @return DeleteCloudPermissionTemplateResponse
     */
    public function deleteCloudPermissionTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteCloudPermissionTemplateWithOptions($request, $runtime);
    }

    /**
     * Deletes a conditional access policy.
     *
     * @remarks
     * Before deleting a specified conditional access policy, ensure that the policy is no longer in use. After the policy is deleted, all configuration data is deleted and cannot be recovered.
     *
     * @param request - DeleteConditionalAccessPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteConditionalAccessPolicyResponse
     *
     * @param DeleteConditionalAccessPolicyRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return DeleteConditionalAccessPolicyResponse
     */
    public function deleteConditionalAccessPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->conditionalAccessPolicyId) {
            @$query['ConditionalAccessPolicyId'] = $request->conditionalAccessPolicyId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteConditionalAccessPolicy',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteConditionalAccessPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a conditional access policy.
     *
     * @remarks
     * Before deleting a specified conditional access policy, ensure that the policy is no longer in use. After the policy is deleted, all configuration data is deleted and cannot be recovered.
     *
     * @param request - DeleteConditionalAccessPolicyRequest
     *
     * @returns DeleteConditionalAccessPolicyResponse
     *
     * @param DeleteConditionalAccessPolicyRequest $request
     *
     * @return DeleteConditionalAccessPolicyResponse
     */
    public function deleteConditionalAccessPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteConditionalAccessPolicyWithOptions($request, $runtime);
    }

    /**
     * Deletes a credential resource.
     *
     * @param request - DeleteCredentialRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteCredentialResponse
     *
     * @param DeleteCredentialRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return DeleteCredentialResponse
     */
    public function deleteCredentialWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->credentialId) {
            @$query['CredentialId'] = $request->credentialId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteCredential',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteCredentialResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a credential resource.
     *
     * @param request - DeleteCredentialRequest
     *
     * @returns DeleteCredentialResponse
     *
     * @param DeleteCredentialRequest $request
     *
     * @return DeleteCredentialResponse
     */
    public function deleteCredential($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteCredentialWithOptions($request, $runtime);
    }

    /**
     * Deletes a credential provider.
     *
     * @param request - DeleteCredentialProviderRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteCredentialProviderResponse
     *
     * @param DeleteCredentialProviderRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DeleteCredentialProviderResponse
     */
    public function deleteCredentialProviderWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->credentialProviderId) {
            @$query['CredentialProviderId'] = $request->credentialProviderId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteCredentialProvider',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteCredentialProviderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a credential provider.
     *
     * @param request - DeleteCredentialProviderRequest
     *
     * @returns DeleteCredentialProviderResponse
     *
     * @param DeleteCredentialProviderRequest $request
     *
     * @return DeleteCredentialProviderResponse
     */
    public function deleteCredentialProvider($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteCredentialProviderWithOptions($request, $runtime);
    }

    /**
     * Deletes an extension field.
     *
     * @param request - DeleteCustomFieldRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteCustomFieldResponse
     *
     * @param DeleteCustomFieldRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteCustomFieldResponse
     */
    public function deleteCustomFieldWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->fieldId) {
            @$query['FieldId'] = $request->fieldId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteCustomField',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteCustomFieldResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an extension field.
     *
     * @param request - DeleteCustomFieldRequest
     *
     * @returns DeleteCustomFieldResponse
     *
     * @param DeleteCustomFieldRequest $request
     *
     * @return DeleteCustomFieldResponse
     */
    public function deleteCustomField($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteCustomFieldWithOptions($request, $runtime);
    }

    /**
     * Deletes custom terms.
     *
     * @param request - DeleteCustomPrivacyPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteCustomPrivacyPolicyResponse
     *
     * @param DeleteCustomPrivacyPolicyRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DeleteCustomPrivacyPolicyResponse
     */
    public function deleteCustomPrivacyPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->customPrivacyPolicyId) {
            @$query['CustomPrivacyPolicyId'] = $request->customPrivacyPolicyId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteCustomPrivacyPolicy',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteCustomPrivacyPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes custom terms.
     *
     * @param request - DeleteCustomPrivacyPolicyRequest
     *
     * @returns DeleteCustomPrivacyPolicyResponse
     *
     * @param DeleteCustomPrivacyPolicyRequest $request
     *
     * @return DeleteCustomPrivacyPolicyResponse
     */
    public function deleteCustomPrivacyPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteCustomPrivacyPolicyWithOptions($request, $runtime);
    }

    /**
     * Deletes a custom domain name of a specified EIAM instance. Deletion of the initial domain name and default domain name of the instance is rejected.
     *
     * @param request - DeleteDomainRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDomainResponse
     *
     * @param DeleteDomainRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return DeleteDomainResponse
     */
    public function deleteDomainWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->domainId) {
            @$query['DomainId'] = $request->domainId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteDomain',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteDomainResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a custom domain name of a specified EIAM instance. Deletion of the initial domain name and default domain name of the instance is rejected.
     *
     * @param request - DeleteDomainRequest
     *
     * @returns DeleteDomainResponse
     *
     * @param DeleteDomainRequest $request
     *
     * @return DeleteDomainResponse
     */
    public function deleteDomain($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteDomainWithOptions($request, $runtime);
    }

    /**
     * Deletes the proxy token for a specified domain name of an EIAM instance. Only disabled proxy tokens can be deleted.
     *
     * @param request - DeleteDomainProxyTokenRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDomainProxyTokenResponse
     *
     * @param DeleteDomainProxyTokenRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DeleteDomainProxyTokenResponse
     */
    public function deleteDomainProxyTokenWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->domainId) {
            @$query['DomainId'] = $request->domainId;
        }

        if (null !== $request->domainProxyTokenId) {
            @$query['DomainProxyTokenId'] = $request->domainProxyTokenId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteDomainProxyToken',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteDomainProxyTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes the proxy token for a specified domain name of an EIAM instance. Only disabled proxy tokens can be deleted.
     *
     * @param request - DeleteDomainProxyTokenRequest
     *
     * @returns DeleteDomainProxyTokenResponse
     *
     * @param DeleteDomainProxyTokenRequest $request
     *
     * @return DeleteDomainProxyTokenResponse
     */
    public function deleteDomainProxyToken($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteDomainProxyTokenWithOptions($request, $runtime);
    }

    /**
     * Deletes a federated trust source.
     *
     * @param request - DeleteFederatedCredentialProviderRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteFederatedCredentialProviderResponse
     *
     * @param DeleteFederatedCredentialProviderRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return DeleteFederatedCredentialProviderResponse
     */
    public function deleteFederatedCredentialProviderWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->federatedCredentialProviderId) {
            @$query['FederatedCredentialProviderId'] = $request->federatedCredentialProviderId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteFederatedCredentialProvider',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteFederatedCredentialProviderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a federated trust source.
     *
     * @param request - DeleteFederatedCredentialProviderRequest
     *
     * @returns DeleteFederatedCredentialProviderResponse
     *
     * @param DeleteFederatedCredentialProviderRequest $request
     *
     * @return DeleteFederatedCredentialProviderResponse
     */
    public function deleteFederatedCredentialProvider($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteFederatedCredentialProviderWithOptions($request, $runtime);
    }

    /**
     * Delete an EIAM account group.
     *
     * @param request - DeleteGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteGroupResponse
     *
     * @param DeleteGroupRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return DeleteGroupResponse
     */
    public function deleteGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteGroup',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Delete an EIAM account group.
     *
     * @param request - DeleteGroupRequest
     *
     * @returns DeleteGroupResponse
     *
     * @param DeleteGroupRequest $request
     *
     * @return DeleteGroupResponse
     */
    public function deleteGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteGroupWithOptions($request, $runtime);
    }

    /**
     * Deletes an identity provider.
     *
     * @param request - DeleteIdentityProviderRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteIdentityProviderResponse
     *
     * @param DeleteIdentityProviderRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DeleteIdentityProviderResponse
     */
    public function deleteIdentityProviderWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->identityProviderId) {
            @$query['IdentityProviderId'] = $request->identityProviderId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteIdentityProvider',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteIdentityProviderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an identity provider.
     *
     * @param request - DeleteIdentityProviderRequest
     *
     * @returns DeleteIdentityProviderResponse
     *
     * @param DeleteIdentityProviderRequest $request
     *
     * @return DeleteIdentityProviderResponse
     */
    public function deleteIdentityProvider($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteIdentityProviderWithOptions($request, $runtime);
    }

    /**
     * Deletes an EIAM instance that is no longer in use.
     *
     * @remarks
     * Ensure that the instance is no longer in use. After an EIAM instance is deleted, all related data is deleted.
     *
     * @param request - DeleteInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteInstanceResponse
     *
     * @param DeleteInstanceRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return DeleteInstanceResponse
     */
    public function deleteInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteInstance',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an EIAM instance that is no longer in use.
     *
     * @remarks
     * Ensure that the instance is no longer in use. After an EIAM instance is deleted, all related data is deleted.
     *
     * @param request - DeleteInstanceRequest
     *
     * @returns DeleteInstanceResponse
     *
     * @param DeleteInstanceRequest $request
     *
     * @return DeleteInstanceResponse
     */
    public function deleteInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteInstanceWithOptions($request, $runtime);
    }

    /**
     * Deletes a dedicated network access endpoint.
     *
     * @param request - DeleteNetworkAccessEndpointRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteNetworkAccessEndpointResponse
     *
     * @param DeleteNetworkAccessEndpointRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DeleteNetworkAccessEndpointResponse
     */
    public function deleteNetworkAccessEndpointWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->networkAccessEndpointId) {
            @$query['NetworkAccessEndpointId'] = $request->networkAccessEndpointId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteNetworkAccessEndpoint',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteNetworkAccessEndpointResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a dedicated network access endpoint.
     *
     * @param request - DeleteNetworkAccessEndpointRequest
     *
     * @returns DeleteNetworkAccessEndpointResponse
     *
     * @param DeleteNetworkAccessEndpointRequest $request
     *
     * @return DeleteNetworkAccessEndpointResponse
     */
    public function deleteNetworkAccessEndpoint($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteNetworkAccessEndpointWithOptions($request, $runtime);
    }

    /**
     * Deletes a network zone object.
     *
     * @param request - DeleteNetworkZoneRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteNetworkZoneResponse
     *
     * @param DeleteNetworkZoneRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteNetworkZoneResponse
     */
    public function deleteNetworkZoneWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->networkZoneId) {
            @$query['NetworkZoneId'] = $request->networkZoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteNetworkZone',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteNetworkZoneResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a network zone object.
     *
     * @param request - DeleteNetworkZoneRequest
     *
     * @returns DeleteNetworkZoneResponse
     *
     * @param DeleteNetworkZoneRequest $request
     *
     * @return DeleteNetworkZoneResponse
     */
    public function deleteNetworkZone($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteNetworkZoneWithOptions($request, $runtime);
    }

    /**
     * Deletes a specified EIAM organization. The deletion fails if the organization contains EIAM accounts or sub-organizations.
     *
     * @param request - DeleteOrganizationalUnitRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteOrganizationalUnitResponse
     *
     * @param DeleteOrganizationalUnitRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DeleteOrganizationalUnitResponse
     */
    public function deleteOrganizationalUnitWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->organizationalUnitId) {
            @$query['OrganizationalUnitId'] = $request->organizationalUnitId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteOrganizationalUnit',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteOrganizationalUnitResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a specified EIAM organization. The deletion fails if the organization contains EIAM accounts or sub-organizations.
     *
     * @param request - DeleteOrganizationalUnitRequest
     *
     * @returns DeleteOrganizationalUnitResponse
     *
     * @param DeleteOrganizationalUnitRequest $request
     *
     * @return DeleteOrganizationalUnitResponse
     */
    public function deleteOrganizationalUnit($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteOrganizationalUnitWithOptions($request, $runtime);
    }

    /**
     * Deletes all data of a specified organization and can force delete all accounts and sub-organizations under the organization.
     *
     * @param request - DeleteOrganizationalUnitChildrenRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteOrganizationalUnitChildrenResponse
     *
     * @param DeleteOrganizationalUnitChildrenRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return DeleteOrganizationalUnitChildrenResponse
     */
    public function deleteOrganizationalUnitChildrenWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->organizationalUnitId) {
            @$query['OrganizationalUnitId'] = $request->organizationalUnitId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteOrganizationalUnitChildren',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteOrganizationalUnitChildrenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes all data of a specified organization and can force delete all accounts and sub-organizations under the organization.
     *
     * @param request - DeleteOrganizationalUnitChildrenRequest
     *
     * @returns DeleteOrganizationalUnitChildrenResponse
     *
     * @param DeleteOrganizationalUnitChildrenRequest $request
     *
     * @return DeleteOrganizationalUnitChildrenResponse
     */
    public function deleteOrganizationalUnitChildren($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteOrganizationalUnitChildrenWithOptions($request, $runtime);
    }

    /**
     * Deletes the scope permissions of a specified resource server.
     *
     * @param request - DeleteResourceServerScopeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteResourceServerScopeResponse
     *
     * @param DeleteResourceServerScopeRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DeleteResourceServerScopeResponse
     */
    public function deleteResourceServerScopeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->resourceServerScopeId) {
            @$query['ResourceServerScopeId'] = $request->resourceServerScopeId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteResourceServerScope',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteResourceServerScopeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes the scope permissions of a specified resource server.
     *
     * @param request - DeleteResourceServerScopeRequest
     *
     * @returns DeleteResourceServerScopeResponse
     *
     * @param DeleteResourceServerScopeRequest $request
     *
     * @return DeleteResourceServerScopeResponse
     */
    public function deleteResourceServerScope($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteResourceServerScopeWithOptions($request, $runtime);
    }

    /**
     * Deletes a trusted origin from a specified EIAM instance.
     *
     * @remarks
     * Deletes a trusted origin from a specified EIAM instance.
     *
     * @param request - DeleteTrustedOriginRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteTrustedOriginResponse
     *
     * @param DeleteTrustedOriginRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DeleteTrustedOriginResponse
     */
    public function deleteTrustedOriginWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->trustedOriginId) {
            @$query['TrustedOriginId'] = $request->trustedOriginId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteTrustedOrigin',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteTrustedOriginResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a trusted origin from a specified EIAM instance.
     *
     * @remarks
     * Deletes a trusted origin from a specified EIAM instance.
     *
     * @param request - DeleteTrustedOriginRequest
     *
     * @returns DeleteTrustedOriginResponse
     *
     * @param DeleteTrustedOriginRequest $request
     *
     * @return DeleteTrustedOriginResponse
     */
    public function deleteTrustedOrigin($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteTrustedOriginWithOptions($request, $runtime);
    }

    /**
     * Deletes a specified EIAM account and clears all information related to the account.
     *
     * @param request - DeleteUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteUserResponse
     *
     * @param DeleteUserRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return DeleteUserResponse
     */
    public function deleteUserWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteUser',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a specified EIAM account and clears all information related to the account.
     *
     * @param request - DeleteUserRequest
     *
     * @returns DeleteUserResponse
     *
     * @param DeleteUserRequest $request
     *
     * @return DeleteUserResponse
     */
    public function deleteUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteUserWithOptions($request, $runtime);
    }

    /**
     * Deletes multiple accounts.
     *
     * @param request - DeleteUsersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteUsersResponse
     *
     * @param DeleteUsersRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return DeleteUsersResponse
     */
    public function deleteUsersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->userIds) {
            @$query['UserIds'] = $request->userIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteUsers',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes multiple accounts.
     *
     * @param request - DeleteUsersRequest
     *
     * @returns DeleteUsersResponse
     *
     * @param DeleteUsersRequest $request
     *
     * @return DeleteUsersResponse
     */
    public function deleteUsers($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteUsersWithOptions($request, $runtime);
    }

    /**
     * Deletes a specified WebAuthn authenticator name.
     *
     * @param request - DeleteWebAuthnAuthenticatorRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteWebAuthnAuthenticatorResponse
     *
     * @param DeleteWebAuthnAuthenticatorRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DeleteWebAuthnAuthenticatorResponse
     */
    public function deleteWebAuthnAuthenticatorWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authenticatorId) {
            @$query['AuthenticatorId'] = $request->authenticatorId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteWebAuthnAuthenticator',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteWebAuthnAuthenticatorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a specified WebAuthn authenticator name.
     *
     * @param request - DeleteWebAuthnAuthenticatorRequest
     *
     * @returns DeleteWebAuthnAuthenticatorResponse
     *
     * @param DeleteWebAuthnAuthenticatorRequest $request
     *
     * @return DeleteWebAuthnAuthenticatorResponse
     */
    public function deleteWebAuthnAuthenticator($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteWebAuthnAuthenticatorWithOptions($request, $runtime);
    }

    /**
     * Disables an application by changing its status from enabled to disabled, making all capabilities of the application unavailable.
     *
     * @remarks
     * When you change an application from the enabled state to the disabled state, all features of the application become unavailable (such as SSO and account synchronization). Confirm that you are aware of the risks that this operation may cause.
     *
     * @param request - DisableApplicationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableApplicationResponse
     *
     * @param DisableApplicationRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DisableApplicationResponse
     */
    public function disableApplicationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableApplication',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableApplicationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables an application by changing its status from enabled to disabled, making all capabilities of the application unavailable.
     *
     * @remarks
     * When you change an application from the enabled state to the disabled state, all features of the application become unavailable (such as SSO and account synchronization). Confirm that you are aware of the risks that this operation may cause.
     *
     * @param request - DisableApplicationRequest
     *
     * @returns DisableApplicationResponse
     *
     * @param DisableApplicationRequest $request
     *
     * @return DisableApplicationResponse
     */
    public function disableApplication($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableApplicationWithOptions($request, $runtime);
    }

    /**
     * Disables the Developer API call feature for an EIAM application.
     *
     * @param request - DisableApplicationApiInvokeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableApplicationApiInvokeResponse
     *
     * @param DisableApplicationApiInvokeRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DisableApplicationApiInvokeResponse
     */
    public function disableApplicationApiInvokeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableApplicationApiInvoke',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableApplicationApiInvokeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables the Developer API call feature for an EIAM application.
     *
     * @param request - DisableApplicationApiInvokeRequest
     *
     * @returns DisableApplicationApiInvokeResponse
     *
     * @param DisableApplicationApiInvokeRequest $request
     *
     * @return DisableApplicationApiInvokeResponse
     */
    public function disableApplicationApiInvoke($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableApplicationApiInvokeWithOptions($request, $runtime);
    }

    /**
     * Disables a client key of an Employee Identity and Access Management (EIAM) application.
     *
     * @param request - DisableApplicationClientSecretRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableApplicationClientSecretResponse
     *
     * @param DisableApplicationClientSecretRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return DisableApplicationClientSecretResponse
     */
    public function disableApplicationClientSecretWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->secretId) {
            @$query['SecretId'] = $request->secretId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableApplicationClientSecret',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableApplicationClientSecretResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables a client key of an Employee Identity and Access Management (EIAM) application.
     *
     * @param request - DisableApplicationClientSecretRequest
     *
     * @returns DisableApplicationClientSecretResponse
     *
     * @param DisableApplicationClientSecretRequest $request
     *
     * @return DisableApplicationClientSecretResponse
     */
    public function disableApplicationClientSecret($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableApplicationClientSecretWithOptions($request, $runtime);
    }

    /**
     * Disables a federated identity credential for an application.
     *
     * @param request - DisableApplicationFederatedCredentialRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableApplicationFederatedCredentialResponse
     *
     * @param DisableApplicationFederatedCredentialRequest $request
     * @param RuntimeOptions                               $runtime
     *
     * @return DisableApplicationFederatedCredentialResponse
     */
    public function disableApplicationFederatedCredentialWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationFederatedCredentialId) {
            @$query['ApplicationFederatedCredentialId'] = $request->applicationFederatedCredentialId;
        }

        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableApplicationFederatedCredential',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableApplicationFederatedCredentialResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables a federated identity credential for an application.
     *
     * @param request - DisableApplicationFederatedCredentialRequest
     *
     * @returns DisableApplicationFederatedCredentialResponse
     *
     * @param DisableApplicationFederatedCredentialRequest $request
     *
     * @return DisableApplicationFederatedCredentialResponse
     */
    public function disableApplicationFederatedCredential($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableApplicationFederatedCredentialWithOptions($request, $runtime);
    }

    /**
     * Disables the machine-to-machine (M2M) client capability for an application. When this feature is enabled, the application can act as a caller (that is, an OAuth client) to initiate access to resources.
     *
     * @param request - DisableApplicationM2MClientRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableApplicationM2MClientResponse
     *
     * @param DisableApplicationM2MClientRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DisableApplicationM2MClientResponse
     */
    public function disableApplicationM2MClientWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableApplicationM2MClient',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableApplicationM2MClientResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables the machine-to-machine (M2M) client capability for an application. When this feature is enabled, the application can act as a caller (that is, an OAuth client) to initiate access to resources.
     *
     * @param request - DisableApplicationM2MClientRequest
     *
     * @returns DisableApplicationM2MClientResponse
     *
     * @param DisableApplicationM2MClientRequest $request
     *
     * @return DisableApplicationM2MClientResponse
     */
    public function disableApplicationM2MClient($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableApplicationM2MClientWithOptions($request, $runtime);
    }

    /**
     * Disables the account synchronization feature for an application in Identity as a Service (IDaaS) Employee Identity and Access Management (EIAM).
     *
     * @param request - DisableApplicationProvisioningRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableApplicationProvisioningResponse
     *
     * @param DisableApplicationProvisioningRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return DisableApplicationProvisioningResponse
     */
    public function disableApplicationProvisioningWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableApplicationProvisioning',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableApplicationProvisioningResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables the account synchronization feature for an application in Identity as a Service (IDaaS) Employee Identity and Access Management (EIAM).
     *
     * @param request - DisableApplicationProvisioningRequest
     *
     * @returns DisableApplicationProvisioningResponse
     *
     * @param DisableApplicationProvisioningRequest $request
     *
     * @return DisableApplicationProvisioningResponse
     */
    public function disableApplicationProvisioning($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableApplicationProvisioningWithOptions($request, $runtime);
    }

    /**
     * Disables the ResourceServer capability for a specified application.
     *
     * @param request - DisableApplicationResourceServerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableApplicationResourceServerResponse
     *
     * @param DisableApplicationResourceServerRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return DisableApplicationResourceServerResponse
     */
    public function disableApplicationResourceServerWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableApplicationResourceServer',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableApplicationResourceServerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables the ResourceServer capability for a specified application.
     *
     * @param request - DisableApplicationResourceServerRequest
     *
     * @returns DisableApplicationResourceServerResponse
     *
     * @param DisableApplicationResourceServerRequest $request
     *
     * @return DisableApplicationResourceServerResponse
     */
    public function disableApplicationResourceServer($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableApplicationResourceServerWithOptions($request, $runtime);
    }

    /**
     * Disables the single sign-on (SSO) feature for an EIAM application. After this feature is disabled, employees cannot use SSO to log on to the application.
     *
     * @param request - DisableApplicationSsoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableApplicationSsoResponse
     *
     * @param DisableApplicationSsoRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DisableApplicationSsoResponse
     */
    public function disableApplicationSsoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableApplicationSso',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableApplicationSsoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables the single sign-on (SSO) feature for an EIAM application. After this feature is disabled, employees cannot use SSO to log on to the application.
     *
     * @param request - DisableApplicationSsoRequest
     *
     * @returns DisableApplicationSsoResponse
     *
     * @param DisableApplicationSsoRequest $request
     *
     * @return DisableApplicationSsoResponse
     */
    public function disableApplicationSso($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableApplicationSsoWithOptions($request, $runtime);
    }

    /**
     * Disables an application token.
     *
     * @remarks
     * When an application is disabled, all its features such as SSO and account synchronization become unavailable. Make sure that you are aware of the potential risks of this operation.
     *
     * @param request - DisableApplicationTokenRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableApplicationTokenResponse
     *
     * @param DisableApplicationTokenRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DisableApplicationTokenResponse
     */
    public function disableApplicationTokenWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->applicationTokenId) {
            @$query['ApplicationTokenId'] = $request->applicationTokenId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableApplicationToken',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableApplicationTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables an application token.
     *
     * @remarks
     * When an application is disabled, all its features such as SSO and account synchronization become unavailable. Make sure that you are aware of the potential risks of this operation.
     *
     * @param request - DisableApplicationTokenRequest
     *
     * @returns DisableApplicationTokenResponse
     *
     * @param DisableApplicationTokenRequest $request
     *
     * @return DisableApplicationTokenResponse
     */
    public function disableApplicationToken($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableApplicationTokenWithOptions($request, $runtime);
    }

    /**
     * Disables an authorization rule.
     *
     * @param request - DisableAuthorizationRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableAuthorizationRuleResponse
     *
     * @param DisableAuthorizationRuleRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DisableAuthorizationRuleResponse
     */
    public function disableAuthorizationRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authorizationRuleId) {
            @$query['AuthorizationRuleId'] = $request->authorizationRuleId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DisableAuthorizationRule',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableAuthorizationRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables an authorization rule.
     *
     * @param request - DisableAuthorizationRuleRequest
     *
     * @returns DisableAuthorizationRuleResponse
     *
     * @param DisableAuthorizationRuleRequest $request
     *
     * @return DisableAuthorizationRuleResponse
     */
    public function disableAuthorizationRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableAuthorizationRuleWithOptions($request, $runtime);
    }

    /**
     * Disables a brand.
     *
     * @param request - DisableBrandRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableBrandResponse
     *
     * @param DisableBrandRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return DisableBrandResponse
     */
    public function disableBrandWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->brandId) {
            @$query['BrandId'] = $request->brandId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableBrand',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableBrandResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables a brand.
     *
     * @param request - DisableBrandRequest
     *
     * @returns DisableBrandResponse
     *
     * @param DisableBrandRequest $request
     *
     * @return DisableBrandResponse
     */
    public function disableBrand($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableBrandWithOptions($request, $runtime);
    }

    /**
     * Disables the specified application ClientPublicKey.
     *
     * @param request - DisableClientPublicKeyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableClientPublicKeyResponse
     *
     * @param DisableClientPublicKeyRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DisableClientPublicKeyResponse
     */
    public function disableClientPublicKeyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->clientPublicKeyId) {
            @$query['ClientPublicKeyId'] = $request->clientPublicKeyId;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableClientPublicKey',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableClientPublicKeyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables the specified application ClientPublicKey.
     *
     * @param request - DisableClientPublicKeyRequest
     *
     * @returns DisableClientPublicKeyResponse
     *
     * @param DisableClientPublicKeyRequest $request
     *
     * @return DisableClientPublicKeyResponse
     */
    public function disableClientPublicKey($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableClientPublicKeyWithOptions($request, $runtime);
    }

    /**
     * Disables the privileges of a cloud account.
     *
     * @param request - DisableCloudAccountPrivilegeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableCloudAccountPrivilegeResponse
     *
     * @param DisableCloudAccountPrivilegeRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return DisableCloudAccountPrivilegeResponse
     */
    public function disableCloudAccountPrivilegeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->cloudAccountId) {
            @$query['CloudAccountId'] = $request->cloudAccountId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableCloudAccountPrivilege',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableCloudAccountPrivilegeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables the privileges of a cloud account.
     *
     * @param request - DisableCloudAccountPrivilegeRequest
     *
     * @returns DisableCloudAccountPrivilegeResponse
     *
     * @param DisableCloudAccountPrivilegeRequest $request
     *
     * @return DisableCloudAccountPrivilegeResponse
     */
    public function disableCloudAccountPrivilege($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableCloudAccountPrivilegeWithOptions($request, $runtime);
    }

    /**
     * Disables a cloud role under a specified cloud account.
     *
     * @param request - DisableCloudAccountRoleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableCloudAccountRoleResponse
     *
     * @param DisableCloudAccountRoleRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DisableCloudAccountRoleResponse
     */
    public function disableCloudAccountRoleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->cloudAccountId) {
            @$query['CloudAccountId'] = $request->cloudAccountId;
        }

        if (null !== $request->cloudAccountRoleId) {
            @$query['CloudAccountRoleId'] = $request->cloudAccountRoleId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableCloudAccountRole',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableCloudAccountRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables a cloud role under a specified cloud account.
     *
     * @param request - DisableCloudAccountRoleRequest
     *
     * @returns DisableCloudAccountRoleResponse
     *
     * @param DisableCloudAccountRoleRequest $request
     *
     * @return DisableCloudAccountRoleResponse
     */
    public function disableCloudAccountRole($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableCloudAccountRoleWithOptions($request, $runtime);
    }

    /**
     * Disables a permission template.
     *
     * @param request - DisableCloudPermissionTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableCloudPermissionTemplateResponse
     *
     * @param DisableCloudPermissionTemplateRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return DisableCloudPermissionTemplateResponse
     */
    public function disableCloudPermissionTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cloudAccountId) {
            @$query['CloudAccountId'] = $request->cloudAccountId;
        }

        if (null !== $request->cloudPermissionTemplateId) {
            @$query['CloudPermissionTemplateId'] = $request->cloudPermissionTemplateId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableCloudPermissionTemplate',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableCloudPermissionTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables a permission template.
     *
     * @param request - DisableCloudPermissionTemplateRequest
     *
     * @returns DisableCloudPermissionTemplateResponse
     *
     * @param DisableCloudPermissionTemplateRequest $request
     *
     * @return DisableCloudPermissionTemplateResponse
     */
    public function disableCloudPermissionTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableCloudPermissionTemplateWithOptions($request, $runtime);
    }

    /**
     * Disables a conditional access policy.
     *
     * @remarks
     * When you change a conditional access policy from the enabled state to the disabled state, the policy no longer intercepts requests. Confirm that you are aware of the security risks that this operation may cause.
     *
     * @param request - DisableConditionalAccessPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableConditionalAccessPolicyResponse
     *
     * @param DisableConditionalAccessPolicyRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return DisableConditionalAccessPolicyResponse
     */
    public function disableConditionalAccessPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->conditionalAccessPolicyId) {
            @$query['ConditionalAccessPolicyId'] = $request->conditionalAccessPolicyId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableConditionalAccessPolicy',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableConditionalAccessPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables a conditional access policy.
     *
     * @remarks
     * When you change a conditional access policy from the enabled state to the disabled state, the policy no longer intercepts requests. Confirm that you are aware of the security risks that this operation may cause.
     *
     * @param request - DisableConditionalAccessPolicyRequest
     *
     * @returns DisableConditionalAccessPolicyResponse
     *
     * @param DisableConditionalAccessPolicyRequest $request
     *
     * @return DisableConditionalAccessPolicyResponse
     */
    public function disableConditionalAccessPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableConditionalAccessPolicyWithOptions($request, $runtime);
    }

    /**
     * Disables a credential resource.
     *
     * @param request - DisableCredentialRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableCredentialResponse
     *
     * @param DisableCredentialRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DisableCredentialResponse
     */
    public function disableCredentialWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->credentialId) {
            @$query['CredentialId'] = $request->credentialId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableCredential',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableCredentialResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables a credential resource.
     *
     * @param request - DisableCredentialRequest
     *
     * @returns DisableCredentialResponse
     *
     * @param DisableCredentialRequest $request
     *
     * @return DisableCredentialResponse
     */
    public function disableCredential($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableCredentialWithOptions($request, $runtime);
    }

    /**
     * Disables a credential provider.
     *
     * @param request - DisableCredentialProviderRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableCredentialProviderResponse
     *
     * @param DisableCredentialProviderRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DisableCredentialProviderResponse
     */
    public function disableCredentialProviderWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->credentialProviderId) {
            @$query['CredentialProviderId'] = $request->credentialProviderId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableCredentialProvider',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableCredentialProviderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables a credential provider.
     *
     * @param request - DisableCredentialProviderRequest
     *
     * @returns DisableCredentialProviderResponse
     *
     * @param DisableCredentialProviderRequest $request
     *
     * @return DisableCredentialProviderResponse
     */
    public function disableCredentialProvider($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableCredentialProviderWithOptions($request, $runtime);
    }

    /**
     * Disables a field.
     *
     * @param request - DisableCustomFieldRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableCustomFieldResponse
     *
     * @param DisableCustomFieldRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DisableCustomFieldResponse
     */
    public function disableCustomFieldWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->fieldId) {
            @$query['FieldId'] = $request->fieldId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableCustomField',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableCustomFieldResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables a field.
     *
     * @param request - DisableCustomFieldRequest
     *
     * @returns DisableCustomFieldResponse
     *
     * @param DisableCustomFieldRequest $request
     *
     * @return DisableCustomFieldResponse
     */
    public function disableCustomField($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableCustomFieldWithOptions($request, $runtime);
    }

    /**
     * Disables custom terms.
     *
     * @param request - DisableCustomPrivacyPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableCustomPrivacyPolicyResponse
     *
     * @param DisableCustomPrivacyPolicyRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return DisableCustomPrivacyPolicyResponse
     */
    public function disableCustomPrivacyPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->customPrivacyPolicyId) {
            @$query['CustomPrivacyPolicyId'] = $request->customPrivacyPolicyId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableCustomPrivacyPolicy',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableCustomPrivacyPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables custom terms.
     *
     * @param request - DisableCustomPrivacyPolicyRequest
     *
     * @returns DisableCustomPrivacyPolicyResponse
     *
     * @param DisableCustomPrivacyPolicyRequest $request
     *
     * @return DisableCustomPrivacyPolicyResponse
     */
    public function disableCustomPrivacyPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableCustomPrivacyPolicyWithOptions($request, $runtime);
    }

    /**
     * Disables a specified domain proxy token for an EIAM instance. After the token is disabled, domain usage is affected.
     *
     * @param request - DisableDomainProxyTokenRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableDomainProxyTokenResponse
     *
     * @param DisableDomainProxyTokenRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DisableDomainProxyTokenResponse
     */
    public function disableDomainProxyTokenWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->domainId) {
            @$query['DomainId'] = $request->domainId;
        }

        if (null !== $request->domainProxyTokenId) {
            @$query['DomainProxyTokenId'] = $request->domainProxyTokenId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableDomainProxyToken',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableDomainProxyTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables a specified domain proxy token for an EIAM instance. After the token is disabled, domain usage is affected.
     *
     * @param request - DisableDomainProxyTokenRequest
     *
     * @returns DisableDomainProxyTokenResponse
     *
     * @param DisableDomainProxyTokenRequest $request
     *
     * @return DisableDomainProxyTokenResponse
     */
    public function disableDomainProxyToken($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableDomainProxyTokenWithOptions($request, $runtime);
    }

    /**
     * Disables a federated credential provider.
     *
     * @param request - DisableFederatedCredentialProviderRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableFederatedCredentialProviderResponse
     *
     * @param DisableFederatedCredentialProviderRequest $request
     * @param RuntimeOptions                            $runtime
     *
     * @return DisableFederatedCredentialProviderResponse
     */
    public function disableFederatedCredentialProviderWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->federatedCredentialProviderId) {
            @$query['FederatedCredentialProviderId'] = $request->federatedCredentialProviderId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableFederatedCredentialProvider',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableFederatedCredentialProviderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables a federated credential provider.
     *
     * @param request - DisableFederatedCredentialProviderRequest
     *
     * @returns DisableFederatedCredentialProviderResponse
     *
     * @param DisableFederatedCredentialProviderRequest $request
     *
     * @return DisableFederatedCredentialProviderResponse
     */
    public function disableFederatedCredentialProvider($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableFederatedCredentialProviderWithOptions($request, $runtime);
    }

    /**
     * Disables advanced configuration.
     *
     * @param request - DisableIdentityProviderAdvancedAbilityRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableIdentityProviderAdvancedAbilityResponse
     *
     * @param DisableIdentityProviderAdvancedAbilityRequest $request
     * @param RuntimeOptions                                $runtime
     *
     * @return DisableIdentityProviderAdvancedAbilityResponse
     */
    public function disableIdentityProviderAdvancedAbilityWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->identityProviderId) {
            @$query['IdentityProviderId'] = $request->identityProviderId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableIdentityProviderAdvancedAbility',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableIdentityProviderAdvancedAbilityResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables advanced configuration.
     *
     * @param request - DisableIdentityProviderAdvancedAbilityRequest
     *
     * @returns DisableIdentityProviderAdvancedAbilityResponse
     *
     * @param DisableIdentityProviderAdvancedAbilityRequest $request
     *
     * @return DisableIdentityProviderAdvancedAbilityResponse
     */
    public function disableIdentityProviderAdvancedAbility($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableIdentityProviderAdvancedAbilityWithOptions($request, $runtime);
    }

    /**
     * Disables authentication.
     *
     * @remarks
     * When you change an application from the enabled state to the disabled state, all features of the application, such as SSO and account synchronization, become unavailable. Make sure that you are aware of the potential risks of this operation.
     *
     * @param request - DisableIdentityProviderAuthnRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableIdentityProviderAuthnResponse
     *
     * @param DisableIdentityProviderAuthnRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return DisableIdentityProviderAuthnResponse
     */
    public function disableIdentityProviderAuthnWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->identityProviderId) {
            @$query['IdentityProviderId'] = $request->identityProviderId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableIdentityProviderAuthn',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableIdentityProviderAuthnResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables authentication.
     *
     * @remarks
     * When you change an application from the enabled state to the disabled state, all features of the application, such as SSO and account synchronization, become unavailable. Make sure that you are aware of the potential risks of this operation.
     *
     * @param request - DisableIdentityProviderAuthnRequest
     *
     * @returns DisableIdentityProviderAuthnResponse
     *
     * @param DisableIdentityProviderAuthnRequest $request
     *
     * @return DisableIdentityProviderAuthnResponse
     */
    public function disableIdentityProviderAuthn($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableIdentityProviderAuthnWithOptions($request, $runtime);
    }

    /**
     * Disables the inbound synchronization feature of an identity provider.
     *
     * @param request - DisableIdentityProviderUdPullRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableIdentityProviderUdPullResponse
     *
     * @param DisableIdentityProviderUdPullRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return DisableIdentityProviderUdPullResponse
     */
    public function disableIdentityProviderUdPullWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->identityProviderId) {
            @$query['IdentityProviderId'] = $request->identityProviderId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableIdentityProviderUdPull',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableIdentityProviderUdPullResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables the inbound synchronization feature of an identity provider.
     *
     * @param request - DisableIdentityProviderUdPullRequest
     *
     * @returns DisableIdentityProviderUdPullResponse
     *
     * @param DisableIdentityProviderUdPullRequest $request
     *
     * @return DisableIdentityProviderUdPullResponse
     */
    public function disableIdentityProviderUdPull($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableIdentityProviderUdPullWithOptions($request, $runtime);
    }

    /**
     * Disables automatic redirect from the initialization domain to the default domain for an EIAM instance. After disabling, accessing the portal via the initialization domain will no longer redirect to the default domain.
     *
     * @param request - DisableInitDomainAutoRedirectRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableInitDomainAutoRedirectResponse
     *
     * @param DisableInitDomainAutoRedirectRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return DisableInitDomainAutoRedirectResponse
     */
    public function disableInitDomainAutoRedirectWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableInitDomainAutoRedirect',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableInitDomainAutoRedirectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables automatic redirect from the initialization domain to the default domain for an EIAM instance. After disabling, accessing the portal via the initialization domain will no longer redirect to the default domain.
     *
     * @param request - DisableInitDomainAutoRedirectRequest
     *
     * @returns DisableInitDomainAutoRedirectResponse
     *
     * @param DisableInitDomainAutoRedirectRequest $request
     *
     * @return DisableInitDomainAutoRedirectResponse
     */
    public function disableInitDomainAutoRedirect($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableInitDomainAutoRedirectWithOptions($request, $runtime);
    }

    /**
     * Disables an internal authentication source.
     *
     * @param request - DisableInternalAuthenticationSourceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableInternalAuthenticationSourceResponse
     *
     * @param DisableInternalAuthenticationSourceRequest $request
     * @param RuntimeOptions                             $runtime
     *
     * @return DisableInternalAuthenticationSourceResponse
     */
    public function disableInternalAuthenticationSourceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authenticationSourceId) {
            @$query['AuthenticationSourceId'] = $request->authenticationSourceId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableInternalAuthenticationSource',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableInternalAuthenticationSourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables an internal authentication source.
     *
     * @param request - DisableInternalAuthenticationSourceRequest
     *
     * @returns DisableInternalAuthenticationSourceResponse
     *
     * @param DisableInternalAuthenticationSourceRequest $request
     *
     * @return DisableInternalAuthenticationSourceResponse
     */
    public function disableInternalAuthenticationSource($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableInternalAuthenticationSourceWithOptions($request, $runtime);
    }

    /**
     * Disables the custom subject capability of a specified resource server.
     *
     * @param request - DisableResourceServerCustomSubjectRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableResourceServerCustomSubjectResponse
     *
     * @param DisableResourceServerCustomSubjectRequest $request
     * @param RuntimeOptions                            $runtime
     *
     * @return DisableResourceServerCustomSubjectResponse
     */
    public function disableResourceServerCustomSubjectWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableResourceServerCustomSubject',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableResourceServerCustomSubjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables the custom subject capability of a specified resource server.
     *
     * @param request - DisableResourceServerCustomSubjectRequest
     *
     * @returns DisableResourceServerCustomSubjectResponse
     *
     * @param DisableResourceServerCustomSubjectRequest $request
     *
     * @return DisableResourceServerCustomSubjectResponse
     */
    public function disableResourceServerCustomSubject($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableResourceServerCustomSubjectWithOptions($request, $runtime);
    }

    /**
     * Disables a trusted origin in a specified EIAM instance.
     *
     * @remarks
     * Disables a trusted origin in a specified EIAM instance.
     *
     * @param request - DisableTrustedOriginRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableTrustedOriginResponse
     *
     * @param DisableTrustedOriginRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DisableTrustedOriginResponse
     */
    public function disableTrustedOriginWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->trustedOriginId) {
            @$query['TrustedOriginId'] = $request->trustedOriginId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableTrustedOrigin',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableTrustedOriginResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables a trusted origin in a specified EIAM instance.
     *
     * @remarks
     * Disables a trusted origin in a specified EIAM instance.
     *
     * @param request - DisableTrustedOriginRequest
     *
     * @returns DisableTrustedOriginResponse
     *
     * @param DisableTrustedOriginRequest $request
     *
     * @return DisableTrustedOriginResponse
     */
    public function disableTrustedOrigin($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableTrustedOriginWithOptions($request, $runtime);
    }

    /**
     * Sets the status of an account to disabled. If the account is already disabled, the operation returns a success response.
     *
     * @param request - DisableUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableUserResponse
     *
     * @param DisableUserRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return DisableUserResponse
     */
    public function disableUserWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableUser',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets the status of an account to disabled. If the account is already disabled, the operation returns a success response.
     *
     * @param request - DisableUserRequest
     *
     * @returns DisableUserResponse
     *
     * @param DisableUserRequest $request
     *
     * @return DisableUserResponse
     */
    public function disableUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableUserWithOptions($request, $runtime);
    }

    /**
     * Enables a disabled Employee Identity and Access Management (EIAM) application.
     *
     * @param request - EnableApplicationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableApplicationResponse
     *
     * @param EnableApplicationRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return EnableApplicationResponse
     */
    public function enableApplicationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableApplication',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableApplicationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables a disabled Employee Identity and Access Management (EIAM) application.
     *
     * @param request - EnableApplicationRequest
     *
     * @returns EnableApplicationResponse
     *
     * @param EnableApplicationRequest $request
     *
     * @return EnableApplicationResponse
     */
    public function enableApplication($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableApplicationWithOptions($request, $runtime);
    }

    /**
     * Enables the Developer API invocation feature for an EIAM application.
     *
     * @param request - EnableApplicationApiInvokeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableApplicationApiInvokeResponse
     *
     * @param EnableApplicationApiInvokeRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return EnableApplicationApiInvokeResponse
     */
    public function enableApplicationApiInvokeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableApplicationApiInvoke',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableApplicationApiInvokeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables the Developer API invocation feature for an EIAM application.
     *
     * @param request - EnableApplicationApiInvokeRequest
     *
     * @returns EnableApplicationApiInvokeResponse
     *
     * @param EnableApplicationApiInvokeRequest $request
     *
     * @return EnableApplicationApiInvokeResponse
     */
    public function enableApplicationApiInvoke($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableApplicationApiInvokeWithOptions($request, $runtime);
    }

    /**
     * Enables a client secret for an EIAM application.
     *
     * @param request - EnableApplicationClientSecretRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableApplicationClientSecretResponse
     *
     * @param EnableApplicationClientSecretRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return EnableApplicationClientSecretResponse
     */
    public function enableApplicationClientSecretWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->secretId) {
            @$query['SecretId'] = $request->secretId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableApplicationClientSecret',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableApplicationClientSecretResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables a client secret for an EIAM application.
     *
     * @param request - EnableApplicationClientSecretRequest
     *
     * @returns EnableApplicationClientSecretResponse
     *
     * @param EnableApplicationClientSecretRequest $request
     *
     * @return EnableApplicationClientSecretResponse
     */
    public function enableApplicationClientSecret($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableApplicationClientSecretWithOptions($request, $runtime);
    }

    /**
     * Enables an application federated credential.
     *
     * @param request - EnableApplicationFederatedCredentialRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableApplicationFederatedCredentialResponse
     *
     * @param EnableApplicationFederatedCredentialRequest $request
     * @param RuntimeOptions                              $runtime
     *
     * @return EnableApplicationFederatedCredentialResponse
     */
    public function enableApplicationFederatedCredentialWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationFederatedCredentialId) {
            @$query['ApplicationFederatedCredentialId'] = $request->applicationFederatedCredentialId;
        }

        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableApplicationFederatedCredential',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableApplicationFederatedCredentialResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables an application federated credential.
     *
     * @param request - EnableApplicationFederatedCredentialRequest
     *
     * @returns EnableApplicationFederatedCredentialResponse
     *
     * @param EnableApplicationFederatedCredentialRequest $request
     *
     * @return EnableApplicationFederatedCredentialResponse
     */
    public function enableApplicationFederatedCredential($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableApplicationFederatedCredentialWithOptions($request, $runtime);
    }

    /**
     * Enables the machine-to-machine (M2M) client capability for an application. After this feature is enabled, the application can act as a caller (an OAuth client) to access resources.
     *
     * @param request - EnableApplicationM2MClientRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableApplicationM2MClientResponse
     *
     * @param EnableApplicationM2MClientRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return EnableApplicationM2MClientResponse
     */
    public function enableApplicationM2MClientWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableApplicationM2MClient',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableApplicationM2MClientResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables the machine-to-machine (M2M) client capability for an application. After this feature is enabled, the application can act as a caller (an OAuth client) to access resources.
     *
     * @param request - EnableApplicationM2MClientRequest
     *
     * @returns EnableApplicationM2MClientResponse
     *
     * @param EnableApplicationM2MClientRequest $request
     *
     * @return EnableApplicationM2MClientResponse
     */
    public function enableApplicationM2MClient($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableApplicationM2MClientWithOptions($request, $runtime);
    }

    /**
     * Enables the account synchronization feature for an application in Identity as a Service (IDaaS) Employee Identity and Access Management (EIAM).
     *
     * @param request - EnableApplicationProvisioningRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableApplicationProvisioningResponse
     *
     * @param EnableApplicationProvisioningRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return EnableApplicationProvisioningResponse
     */
    public function enableApplicationProvisioningWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableApplicationProvisioning',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableApplicationProvisioningResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables the account synchronization feature for an application in Identity as a Service (IDaaS) Employee Identity and Access Management (EIAM).
     *
     * @param request - EnableApplicationProvisioningRequest
     *
     * @returns EnableApplicationProvisioningResponse
     *
     * @param EnableApplicationProvisioningRequest $request
     *
     * @return EnableApplicationProvisioningResponse
     */
    public function enableApplicationProvisioning($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableApplicationProvisioningWithOptions($request, $runtime);
    }

    /**
     * Enables the ResourceServer capability for a specified application.
     *
     * @param request - EnableApplicationResourceServerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableApplicationResourceServerResponse
     *
     * @param EnableApplicationResourceServerRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return EnableApplicationResourceServerResponse
     */
    public function enableApplicationResourceServerWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableApplicationResourceServer',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableApplicationResourceServerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables the ResourceServer capability for a specified application.
     *
     * @param request - EnableApplicationResourceServerRequest
     *
     * @returns EnableApplicationResourceServerResponse
     *
     * @param EnableApplicationResourceServerRequest $request
     *
     * @return EnableApplicationResourceServerResponse
     */
    public function enableApplicationResourceServer($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableApplicationResourceServerWithOptions($request, $runtime);
    }

    /**
     * Enables the SSO feature for an EIAM application.
     *
     * @param request - EnableApplicationSsoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableApplicationSsoResponse
     *
     * @param EnableApplicationSsoRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return EnableApplicationSsoResponse
     */
    public function enableApplicationSsoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableApplicationSso',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableApplicationSsoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables the SSO feature for an EIAM application.
     *
     * @param request - EnableApplicationSsoRequest
     *
     * @returns EnableApplicationSsoResponse
     *
     * @param EnableApplicationSsoRequest $request
     *
     * @return EnableApplicationSsoResponse
     */
    public function enableApplicationSso($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableApplicationSsoWithOptions($request, $runtime);
    }

    /**
     * Enables an application token.
     *
     * @param request - EnableApplicationTokenRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableApplicationTokenResponse
     *
     * @param EnableApplicationTokenRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return EnableApplicationTokenResponse
     */
    public function enableApplicationTokenWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->applicationTokenId) {
            @$query['ApplicationTokenId'] = $request->applicationTokenId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableApplicationToken',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableApplicationTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables an application token.
     *
     * @param request - EnableApplicationTokenRequest
     *
     * @returns EnableApplicationTokenResponse
     *
     * @param EnableApplicationTokenRequest $request
     *
     * @return EnableApplicationTokenResponse
     */
    public function enableApplicationToken($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableApplicationTokenWithOptions($request, $runtime);
    }

    /**
     * Enables an authorization rule.
     *
     * @param request - EnableAuthorizationRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableAuthorizationRuleResponse
     *
     * @param EnableAuthorizationRuleRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return EnableAuthorizationRuleResponse
     */
    public function enableAuthorizationRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authorizationRuleId) {
            @$query['AuthorizationRuleId'] = $request->authorizationRuleId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'EnableAuthorizationRule',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableAuthorizationRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables an authorization rule.
     *
     * @param request - EnableAuthorizationRuleRequest
     *
     * @returns EnableAuthorizationRuleResponse
     *
     * @param EnableAuthorizationRuleRequest $request
     *
     * @return EnableAuthorizationRuleResponse
     */
    public function enableAuthorizationRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableAuthorizationRuleWithOptions($request, $runtime);
    }

    /**
     * Enables a brand.
     *
     * @param request - EnableBrandRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableBrandResponse
     *
     * @param EnableBrandRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return EnableBrandResponse
     */
    public function enableBrandWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->brandId) {
            @$query['BrandId'] = $request->brandId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableBrand',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableBrandResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables a brand.
     *
     * @param request - EnableBrandRequest
     *
     * @returns EnableBrandResponse
     *
     * @param EnableBrandRequest $request
     *
     * @return EnableBrandResponse
     */
    public function enableBrand($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableBrandWithOptions($request, $runtime);
    }

    /**
     * Enables the specified application ClientPublicKey.
     *
     * @param request - EnableClientPublicKeyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableClientPublicKeyResponse
     *
     * @param EnableClientPublicKeyRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return EnableClientPublicKeyResponse
     */
    public function enableClientPublicKeyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->clientPublicKeyId) {
            @$query['ClientPublicKeyId'] = $request->clientPublicKeyId;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableClientPublicKey',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableClientPublicKeyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables the specified application ClientPublicKey.
     *
     * @param request - EnableClientPublicKeyRequest
     *
     * @returns EnableClientPublicKeyResponse
     *
     * @param EnableClientPublicKeyRequest $request
     *
     * @return EnableClientPublicKeyResponse
     */
    public function enableClientPublicKey($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableClientPublicKeyWithOptions($request, $runtime);
    }

    /**
     * Enables privileges for a cloud account.
     *
     * @param request - EnableCloudAccountPrivilegeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableCloudAccountPrivilegeResponse
     *
     * @param EnableCloudAccountPrivilegeRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return EnableCloudAccountPrivilegeResponse
     */
    public function enableCloudAccountPrivilegeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->cloudAccountId) {
            @$query['CloudAccountId'] = $request->cloudAccountId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableCloudAccountPrivilege',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableCloudAccountPrivilegeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables privileges for a cloud account.
     *
     * @param request - EnableCloudAccountPrivilegeRequest
     *
     * @returns EnableCloudAccountPrivilegeResponse
     *
     * @param EnableCloudAccountPrivilegeRequest $request
     *
     * @return EnableCloudAccountPrivilegeResponse
     */
    public function enableCloudAccountPrivilege($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableCloudAccountPrivilegeWithOptions($request, $runtime);
    }

    /**
     * Enables a cloud role for a specified cloud account.
     *
     * @param request - EnableCloudAccountRoleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableCloudAccountRoleResponse
     *
     * @param EnableCloudAccountRoleRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return EnableCloudAccountRoleResponse
     */
    public function enableCloudAccountRoleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->cloudAccountId) {
            @$query['CloudAccountId'] = $request->cloudAccountId;
        }

        if (null !== $request->cloudAccountRoleId) {
            @$query['CloudAccountRoleId'] = $request->cloudAccountRoleId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableCloudAccountRole',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableCloudAccountRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables a cloud role for a specified cloud account.
     *
     * @param request - EnableCloudAccountRoleRequest
     *
     * @returns EnableCloudAccountRoleResponse
     *
     * @param EnableCloudAccountRoleRequest $request
     *
     * @return EnableCloudAccountRoleResponse
     */
    public function enableCloudAccountRole($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableCloudAccountRoleWithOptions($request, $runtime);
    }

    /**
     * Enables a permission template.
     *
     * @param request - EnableCloudPermissionTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableCloudPermissionTemplateResponse
     *
     * @param EnableCloudPermissionTemplateRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return EnableCloudPermissionTemplateResponse
     */
    public function enableCloudPermissionTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cloudAccountId) {
            @$query['CloudAccountId'] = $request->cloudAccountId;
        }

        if (null !== $request->cloudPermissionTemplateId) {
            @$query['CloudPermissionTemplateId'] = $request->cloudPermissionTemplateId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableCloudPermissionTemplate',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableCloudPermissionTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables a permission template.
     *
     * @param request - EnableCloudPermissionTemplateRequest
     *
     * @returns EnableCloudPermissionTemplateResponse
     *
     * @param EnableCloudPermissionTemplateRequest $request
     *
     * @return EnableCloudPermissionTemplateResponse
     */
    public function enableCloudPermissionTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableCloudPermissionTemplateWithOptions($request, $runtime);
    }

    /**
     * Enables a conditional access policy.
     *
     * @remarks
     * When a conditional access policy is changed from the enabled state to the disabled state, it no longer intercepts requests. Make sure that you are aware of the potential risks of this operation.
     *
     * @param request - EnableConditionalAccessPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableConditionalAccessPolicyResponse
     *
     * @param EnableConditionalAccessPolicyRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return EnableConditionalAccessPolicyResponse
     */
    public function enableConditionalAccessPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->conditionalAccessPolicyId) {
            @$query['ConditionalAccessPolicyId'] = $request->conditionalAccessPolicyId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableConditionalAccessPolicy',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableConditionalAccessPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables a conditional access policy.
     *
     * @remarks
     * When a conditional access policy is changed from the enabled state to the disabled state, it no longer intercepts requests. Make sure that you are aware of the potential risks of this operation.
     *
     * @param request - EnableConditionalAccessPolicyRequest
     *
     * @returns EnableConditionalAccessPolicyResponse
     *
     * @param EnableConditionalAccessPolicyRequest $request
     *
     * @return EnableConditionalAccessPolicyResponse
     */
    public function enableConditionalAccessPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableConditionalAccessPolicyWithOptions($request, $runtime);
    }

    /**
     * Enables a credential resource.
     *
     * @param request - EnableCredentialRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableCredentialResponse
     *
     * @param EnableCredentialRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return EnableCredentialResponse
     */
    public function enableCredentialWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->credentialId) {
            @$query['CredentialId'] = $request->credentialId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableCredential',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableCredentialResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables a credential resource.
     *
     * @param request - EnableCredentialRequest
     *
     * @returns EnableCredentialResponse
     *
     * @param EnableCredentialRequest $request
     *
     * @return EnableCredentialResponse
     */
    public function enableCredential($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableCredentialWithOptions($request, $runtime);
    }

    /**
     * Enables a credential provider.
     *
     * @param request - EnableCredentialProviderRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableCredentialProviderResponse
     *
     * @param EnableCredentialProviderRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return EnableCredentialProviderResponse
     */
    public function enableCredentialProviderWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->credentialProviderId) {
            @$query['CredentialProviderId'] = $request->credentialProviderId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableCredentialProvider',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableCredentialProviderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables a credential provider.
     *
     * @param request - EnableCredentialProviderRequest
     *
     * @returns EnableCredentialProviderResponse
     *
     * @param EnableCredentialProviderRequest $request
     *
     * @return EnableCredentialProviderResponse
     */
    public function enableCredentialProvider($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableCredentialProviderWithOptions($request, $runtime);
    }

    /**
     * Enables a field.
     *
     * @remarks
     * <props="china">**Before calling this operation, make sure that you fully understand the billing methods and [pricing](https://www.aliyun.com/price/product#/ecs/detail) of IDaaS EIAM.**
     * <props="intl">**Before calling this operation, make sure that you fully understand the billing methods of IDaaS EIAM.**
     *
     * @param request - EnableCustomFieldRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableCustomFieldResponse
     *
     * @param EnableCustomFieldRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return EnableCustomFieldResponse
     */
    public function enableCustomFieldWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->fieldId) {
            @$query['FieldId'] = $request->fieldId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableCustomField',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableCustomFieldResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables a field.
     *
     * @remarks
     * <props="china">**Before calling this operation, make sure that you fully understand the billing methods and [pricing](https://www.aliyun.com/price/product#/ecs/detail) of IDaaS EIAM.**
     * <props="intl">**Before calling this operation, make sure that you fully understand the billing methods of IDaaS EIAM.**
     *
     * @param request - EnableCustomFieldRequest
     *
     * @returns EnableCustomFieldResponse
     *
     * @param EnableCustomFieldRequest $request
     *
     * @return EnableCustomFieldResponse
     */
    public function enableCustomField($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableCustomFieldWithOptions($request, $runtime);
    }

    /**
     * Enables custom terms.
     *
     * @param request - EnableCustomPrivacyPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableCustomPrivacyPolicyResponse
     *
     * @param EnableCustomPrivacyPolicyRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return EnableCustomPrivacyPolicyResponse
     */
    public function enableCustomPrivacyPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->customPrivacyPolicyId) {
            @$query['CustomPrivacyPolicyId'] = $request->customPrivacyPolicyId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableCustomPrivacyPolicy',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableCustomPrivacyPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables custom terms.
     *
     * @param request - EnableCustomPrivacyPolicyRequest
     *
     * @returns EnableCustomPrivacyPolicyResponse
     *
     * @param EnableCustomPrivacyPolicyRequest $request
     *
     * @return EnableCustomPrivacyPolicyResponse
     */
    public function enableCustomPrivacyPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableCustomPrivacyPolicyWithOptions($request, $runtime);
    }

    /**
     * Enables the domain proxy token of a specified EIAM instance to verify domain security.
     *
     * @param request - EnableDomainProxyTokenRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableDomainProxyTokenResponse
     *
     * @param EnableDomainProxyTokenRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return EnableDomainProxyTokenResponse
     */
    public function enableDomainProxyTokenWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->domainId) {
            @$query['DomainId'] = $request->domainId;
        }

        if (null !== $request->domainProxyTokenId) {
            @$query['DomainProxyTokenId'] = $request->domainProxyTokenId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableDomainProxyToken',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableDomainProxyTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables the domain proxy token of a specified EIAM instance to verify domain security.
     *
     * @param request - EnableDomainProxyTokenRequest
     *
     * @returns EnableDomainProxyTokenResponse
     *
     * @param EnableDomainProxyTokenRequest $request
     *
     * @return EnableDomainProxyTokenResponse
     */
    public function enableDomainProxyToken($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableDomainProxyTokenWithOptions($request, $runtime);
    }

    /**
     * Enables a federated trust source.
     *
     * @param request - EnableFederatedCredentialProviderRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableFederatedCredentialProviderResponse
     *
     * @param EnableFederatedCredentialProviderRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return EnableFederatedCredentialProviderResponse
     */
    public function enableFederatedCredentialProviderWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->federatedCredentialProviderId) {
            @$query['FederatedCredentialProviderId'] = $request->federatedCredentialProviderId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableFederatedCredentialProvider',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableFederatedCredentialProviderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables a federated trust source.
     *
     * @param request - EnableFederatedCredentialProviderRequest
     *
     * @returns EnableFederatedCredentialProviderResponse
     *
     * @param EnableFederatedCredentialProviderRequest $request
     *
     * @return EnableFederatedCredentialProviderResponse
     */
    public function enableFederatedCredentialProvider($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableFederatedCredentialProviderWithOptions($request, $runtime);
    }

    /**
     * Enables advanced configuration.
     *
     * @param request - EnableIdentityProviderAdvancedAbilityRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableIdentityProviderAdvancedAbilityResponse
     *
     * @param EnableIdentityProviderAdvancedAbilityRequest $request
     * @param RuntimeOptions                               $runtime
     *
     * @return EnableIdentityProviderAdvancedAbilityResponse
     */
    public function enableIdentityProviderAdvancedAbilityWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->identityProviderId) {
            @$query['IdentityProviderId'] = $request->identityProviderId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableIdentityProviderAdvancedAbility',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableIdentityProviderAdvancedAbilityResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables advanced configuration.
     *
     * @param request - EnableIdentityProviderAdvancedAbilityRequest
     *
     * @returns EnableIdentityProviderAdvancedAbilityResponse
     *
     * @param EnableIdentityProviderAdvancedAbilityRequest $request
     *
     * @return EnableIdentityProviderAdvancedAbilityResponse
     */
    public function enableIdentityProviderAdvancedAbility($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableIdentityProviderAdvancedAbilityWithOptions($request, $runtime);
    }

    /**
     * Enables authentication.
     *
     * @remarks
     * When a conditional access policy is changed from the enabled state to the disabled state, the policy no longer blocks requests. Confirm that you are aware of the potential risks of this operation.
     *
     * @param request - EnableIdentityProviderAuthnRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableIdentityProviderAuthnResponse
     *
     * @param EnableIdentityProviderAuthnRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return EnableIdentityProviderAuthnResponse
     */
    public function enableIdentityProviderAuthnWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->identityProviderId) {
            @$query['IdentityProviderId'] = $request->identityProviderId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableIdentityProviderAuthn',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableIdentityProviderAuthnResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables authentication.
     *
     * @remarks
     * When a conditional access policy is changed from the enabled state to the disabled state, the policy no longer blocks requests. Confirm that you are aware of the potential risks of this operation.
     *
     * @param request - EnableIdentityProviderAuthnRequest
     *
     * @returns EnableIdentityProviderAuthnResponse
     *
     * @param EnableIdentityProviderAuthnRequest $request
     *
     * @return EnableIdentityProviderAuthnResponse
     */
    public function enableIdentityProviderAuthn($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableIdentityProviderAuthnWithOptions($request, $runtime);
    }

    /**
     * Enables the inbound synchronization feature for an identity provider.
     *
     * @param request - EnableIdentityProviderUdPullRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableIdentityProviderUdPullResponse
     *
     * @param EnableIdentityProviderUdPullRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return EnableIdentityProviderUdPullResponse
     */
    public function enableIdentityProviderUdPullWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->identityProviderId) {
            @$query['IdentityProviderId'] = $request->identityProviderId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableIdentityProviderUdPull',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableIdentityProviderUdPullResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables the inbound synchronization feature for an identity provider.
     *
     * @param request - EnableIdentityProviderUdPullRequest
     *
     * @returns EnableIdentityProviderUdPullResponse
     *
     * @param EnableIdentityProviderUdPullRequest $request
     *
     * @return EnableIdentityProviderUdPullResponse
     */
    public function enableIdentityProviderUdPull($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableIdentityProviderUdPullWithOptions($request, $runtime);
    }

    /**
     * Enables automatic redirection from the initialization domain to the default domain for an EIAM instance. After this feature is enabled, accessing the portal through the initialization domain will redirect to the default domain address.
     *
     * @param request - EnableInitDomainAutoRedirectRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableInitDomainAutoRedirectResponse
     *
     * @param EnableInitDomainAutoRedirectRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return EnableInitDomainAutoRedirectResponse
     */
    public function enableInitDomainAutoRedirectWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableInitDomainAutoRedirect',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableInitDomainAutoRedirectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables automatic redirection from the initialization domain to the default domain for an EIAM instance. After this feature is enabled, accessing the portal through the initialization domain will redirect to the default domain address.
     *
     * @param request - EnableInitDomainAutoRedirectRequest
     *
     * @returns EnableInitDomainAutoRedirectResponse
     *
     * @param EnableInitDomainAutoRedirectRequest $request
     *
     * @return EnableInitDomainAutoRedirectResponse
     */
    public function enableInitDomainAutoRedirect($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableInitDomainAutoRedirectWithOptions($request, $runtime);
    }

    /**
     * Enables an internal authentication source.
     *
     * @param request - EnableInternalAuthenticationSourceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableInternalAuthenticationSourceResponse
     *
     * @param EnableInternalAuthenticationSourceRequest $request
     * @param RuntimeOptions                            $runtime
     *
     * @return EnableInternalAuthenticationSourceResponse
     */
    public function enableInternalAuthenticationSourceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authenticationSourceId) {
            @$query['AuthenticationSourceId'] = $request->authenticationSourceId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableInternalAuthenticationSource',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableInternalAuthenticationSourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables an internal authentication source.
     *
     * @param request - EnableInternalAuthenticationSourceRequest
     *
     * @returns EnableInternalAuthenticationSourceResponse
     *
     * @param EnableInternalAuthenticationSourceRequest $request
     *
     * @return EnableInternalAuthenticationSourceResponse
     */
    public function enableInternalAuthenticationSource($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableInternalAuthenticationSourceWithOptions($request, $runtime);
    }

    /**
     * Enables the custom subject capability for a specified resource server. After the custom subject is enabled, the issued access token changes from <clientId> to <clientId>:<client.activeSubjectUrn>, where client.activeSubjectUrn is configured in the attribute mapping of the federated credential for the application.
     *
     * @param request - EnableResourceServerCustomSubjectRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableResourceServerCustomSubjectResponse
     *
     * @param EnableResourceServerCustomSubjectRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return EnableResourceServerCustomSubjectResponse
     */
    public function enableResourceServerCustomSubjectWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableResourceServerCustomSubject',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableResourceServerCustomSubjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables the custom subject capability for a specified resource server. After the custom subject is enabled, the issued access token changes from <clientId> to <clientId>:<client.activeSubjectUrn>, where client.activeSubjectUrn is configured in the attribute mapping of the federated credential for the application.
     *
     * @param request - EnableResourceServerCustomSubjectRequest
     *
     * @returns EnableResourceServerCustomSubjectResponse
     *
     * @param EnableResourceServerCustomSubjectRequest $request
     *
     * @return EnableResourceServerCustomSubjectResponse
     */
    public function enableResourceServerCustomSubject($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableResourceServerCustomSubjectWithOptions($request, $runtime);
    }

    /**
     * Enables a trusted origin in a specified EIAM instance.
     *
     * @remarks
     * Enables a trusted origin in a specified EIAM instance.
     *
     * @param request - EnableTrustedOriginRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableTrustedOriginResponse
     *
     * @param EnableTrustedOriginRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return EnableTrustedOriginResponse
     */
    public function enableTrustedOriginWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->trustedOriginId) {
            @$query['TrustedOriginId'] = $request->trustedOriginId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableTrustedOrigin',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableTrustedOriginResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables a trusted origin in a specified EIAM instance.
     *
     * @remarks
     * Enables a trusted origin in a specified EIAM instance.
     *
     * @param request - EnableTrustedOriginRequest
     *
     * @returns EnableTrustedOriginResponse
     *
     * @param EnableTrustedOriginRequest $request
     *
     * @return EnableTrustedOriginResponse
     */
    public function enableTrustedOrigin($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableTrustedOriginWithOptions($request, $runtime);
    }

    /**
     * Sets an account to the enabled state.
     *
     * @param request - EnableUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableUserResponse
     *
     * @param EnableUserRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return EnableUserResponse
     */
    public function enableUserWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableUser',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets an account to the enabled state.
     *
     * @param request - EnableUserRequest
     *
     * @returns EnableUserResponse
     *
     * @param EnableUserRequest $request
     *
     * @return EnableUserResponse
     */
    public function enableUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableUserWithOptions($request, $runtime);
    }

    /**
     * Parses IdP metadata.
     *
     * @param request - ExecIdentityProviderMetadataUrlResolutionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ExecIdentityProviderMetadataUrlResolutionResponse
     *
     * @param ExecIdentityProviderMetadataUrlResolutionRequest $request
     * @param RuntimeOptions                                   $runtime
     *
     * @return ExecIdentityProviderMetadataUrlResolutionResponse
     */
    public function execIdentityProviderMetadataUrlResolutionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->identityProviderId) {
            @$query['IdentityProviderId'] = $request->identityProviderId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->networkAccessEndpointId) {
            @$query['NetworkAccessEndpointId'] = $request->networkAccessEndpointId;
        }

        if (null !== $request->oidcIssuer) {
            @$query['OidcIssuer'] = $request->oidcIssuer;
        }

        if (null !== $request->samlMetadataUrl) {
            @$query['SamlMetadataUrl'] = $request->samlMetadataUrl;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ExecIdentityProviderMetadataUrlResolution',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ExecIdentityProviderMetadataUrlResolutionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Parses IdP metadata.
     *
     * @param request - ExecIdentityProviderMetadataUrlResolutionRequest
     *
     * @returns ExecIdentityProviderMetadataUrlResolutionResponse
     *
     * @param ExecIdentityProviderMetadataUrlResolutionRequest $request
     *
     * @return ExecIdentityProviderMetadataUrlResolutionResponse
     */
    public function execIdentityProviderMetadataUrlResolution($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->execIdentityProviderMetadataUrlResolutionWithOptions($request, $runtime);
    }

    /**
     * Performs a disaster recovery switchover.
     *
     * @param request - ExecuteInstanceFailoverRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ExecuteInstanceFailoverResponse
     *
     * @param ExecuteInstanceFailoverRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return ExecuteInstanceFailoverResponse
     */
    public function executeInstanceFailoverWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceFailoverStatus) {
            @$query['InstanceFailoverStatus'] = $request->instanceFailoverStatus;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ExecuteInstanceFailover',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ExecuteInstanceFailoverResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a disaster recovery switchover.
     *
     * @param request - ExecuteInstanceFailoverRequest
     *
     * @returns ExecuteInstanceFailoverResponse
     *
     * @param ExecuteInstanceFailoverRequest $request
     *
     * @return ExecuteInstanceFailoverResponse
     */
    public function executeInstanceFailover($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->executeInstanceFailoverWithOptions($request, $runtime);
    }

    /**
     * Generates the download URL for the file import result.
     *
     * @param request - GenerateDownloadUrlForSynchronizationJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GenerateDownloadUrlForSynchronizationJobResponse
     *
     * @param GenerateDownloadUrlForSynchronizationJobRequest $request
     * @param RuntimeOptions                                  $runtime
     *
     * @return GenerateDownloadUrlForSynchronizationJobResponse
     */
    public function generateDownloadUrlForSynchronizationJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->synchronizationJobId) {
            @$query['SynchronizationJobId'] = $request->synchronizationJobId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GenerateDownloadUrlForSynchronizationJob',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GenerateDownloadUrlForSynchronizationJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Generates the download URL for the file import result.
     *
     * @param request - GenerateDownloadUrlForSynchronizationJobRequest
     *
     * @returns GenerateDownloadUrlForSynchronizationJobResponse
     *
     * @param GenerateDownloadUrlForSynchronizationJobRequest $request
     *
     * @return GenerateDownloadUrlForSynchronizationJobResponse
     */
    public function generateDownloadUrlForSynchronizationJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->generateDownloadUrlForSynchronizationJobWithOptions($request, $runtime);
    }

    /**
     * Generates a file import template.
     *
     * @param request - GenerateFileImportTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GenerateFileImportTemplateResponse
     *
     * @param GenerateFileImportTemplateRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return GenerateFileImportTemplateResponse
     */
    public function generateFileImportTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->fieldSelectionEnabled) {
            @$query['FieldSelectionEnabled'] = $request->fieldSelectionEnabled;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->selectedFieldNames) {
            @$query['SelectedFieldNames'] = $request->selectedFieldNames;
        }

        if (null !== $request->targetType) {
            @$query['TargetType'] = $request->targetType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GenerateFileImportTemplate',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GenerateFileImportTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Generates a file import template.
     *
     * @param request - GenerateFileImportTemplateRequest
     *
     * @returns GenerateFileImportTemplateResponse
     *
     * @param GenerateFileImportTemplateRequest $request
     *
     * @return GenerateFileImportTemplateResponse
     */
    public function generateFileImportTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->generateFileImportTemplateWithOptions($request, $runtime);
    }

    /**
     * Obtains an access token to access a resource server by using a specified application as the client identity.
     *
     * @param request - GenerateOauthTokenRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GenerateOauthTokenResponse
     *
     * @param GenerateOauthTokenRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return GenerateOauthTokenResponse
     */
    public function generateOauthTokenWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->audience) {
            @$query['Audience'] = $request->audience;
        }

        if (null !== $request->grantType) {
            @$query['GrantType'] = $request->grantType;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->requestedTokenType) {
            @$query['RequestedTokenType'] = $request->requestedTokenType;
        }

        if (null !== $request->scopeValues) {
            @$query['ScopeValues'] = $request->scopeValues;
        }

        if (null !== $request->subjectToken) {
            @$query['SubjectToken'] = $request->subjectToken;
        }

        if (null !== $request->subjectTokenType) {
            @$query['SubjectTokenType'] = $request->subjectTokenType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GenerateOauthToken',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GenerateOauthTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Obtains an access token to access a resource server by using a specified application as the client identity.
     *
     * @param request - GenerateOauthTokenRequest
     *
     * @returns GenerateOauthTokenResponse
     *
     * @param GenerateOauthTokenRequest $request
     *
     * @return GenerateOauthTokenResponse
     */
    public function generateOauthToken($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->generateOauthTokenWithOptions($request, $runtime);
    }

    /**
     * Retrieves upload credentials.
     *
     * @param request - GenerateUploadAuthRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GenerateUploadAuthResponse
     *
     * @param GenerateUploadAuthRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return GenerateUploadAuthResponse
     */
    public function generateUploadAuthWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->purpose) {
            @$query['Purpose'] = $request->purpose;
        }

        if (null !== $request->type) {
            @$query['Type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GenerateUploadAuth',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GenerateUploadAuthResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves upload credentials.
     *
     * @param request - GenerateUploadAuthRequest
     *
     * @returns GenerateUploadAuthResponse
     *
     * @param GenerateUploadAuthRequest $request
     *
     * @return GenerateUploadAuthResponse
     */
    public function generateUploadAuth($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->generateUploadAuthWithOptions($request, $runtime);
    }

    /**
     * Generates the WebAuthn authenticator registration URL.
     *
     * @param request - GenerateWebAuthnAuthenticatorRegistrationUrlRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GenerateWebAuthnAuthenticatorRegistrationUrlResponse
     *
     * @param GenerateWebAuthnAuthenticatorRegistrationUrlRequest $request
     * @param RuntimeOptions                                      $runtime
     *
     * @return GenerateWebAuthnAuthenticatorRegistrationUrlResponse
     */
    public function generateWebAuthnAuthenticatorRegistrationUrlWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->domainId) {
            @$query['DomainId'] = $request->domainId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GenerateWebAuthnAuthenticatorRegistrationUrl',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GenerateWebAuthnAuthenticatorRegistrationUrlResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Generates the WebAuthn authenticator registration URL.
     *
     * @param request - GenerateWebAuthnAuthenticatorRegistrationUrlRequest
     *
     * @returns GenerateWebAuthnAuthenticatorRegistrationUrlResponse
     *
     * @param GenerateWebAuthnAuthenticatorRegistrationUrlRequest $request
     *
     * @return GenerateWebAuthnAuthenticatorRegistrationUrlResponse
     */
    public function generateWebAuthnAuthenticatorRegistrationUrl($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->generateWebAuthnAuthenticatorRegistrationUrlWithOptions($request, $runtime);
    }

    /**
     * Retrieves the details of a specified EIAM application.
     *
     * @remarks
     * Before deleting a specified EIAM application, ensure that the application is no longer in use. After the application is deleted, all configuration data is deleted and cannot be recovered.
     *
     * @param request - GetApplicationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetApplicationResponse
     *
     * @param GetApplicationRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return GetApplicationResponse
     */
    public function getApplicationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetApplication',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetApplicationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a specified EIAM application.
     *
     * @remarks
     * Before deleting a specified EIAM application, ensure that the application is no longer in use. After the application is deleted, all configuration data is deleted and cannot be recovered.
     *
     * @param request - GetApplicationRequest
     *
     * @returns GetApplicationResponse
     *
     * @param GetApplicationRequest $request
     *
     * @return GetApplicationResponse
     */
    public function getApplication($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getApplicationWithOptions($request, $runtime);
    }

    /**
     * Retrieves the advanced configurations of an application.
     *
     * @param request - GetApplicationAdvancedConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetApplicationAdvancedConfigResponse
     *
     * @param GetApplicationAdvancedConfigRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return GetApplicationAdvancedConfigResponse
     */
    public function getApplicationAdvancedConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetApplicationAdvancedConfig',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetApplicationAdvancedConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the advanced configurations of an application.
     *
     * @param request - GetApplicationAdvancedConfigRequest
     *
     * @returns GetApplicationAdvancedConfigResponse
     *
     * @param GetApplicationAdvancedConfigRequest $request
     *
     * @return GetApplicationAdvancedConfigResponse
     */
    public function getApplicationAdvancedConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getApplicationAdvancedConfigWithOptions($request, $runtime);
    }

    /**
     * Retrieves an application federated credential.
     *
     * @param request - GetApplicationFederatedCredentialRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetApplicationFederatedCredentialResponse
     *
     * @param GetApplicationFederatedCredentialRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return GetApplicationFederatedCredentialResponse
     */
    public function getApplicationFederatedCredentialWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationFederatedCredentialId) {
            @$query['ApplicationFederatedCredentialId'] = $request->applicationFederatedCredentialId;
        }

        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetApplicationFederatedCredential',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetApplicationFederatedCredentialResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves an application federated credential.
     *
     * @param request - GetApplicationFederatedCredentialRequest
     *
     * @returns GetApplicationFederatedCredentialResponse
     *
     * @param GetApplicationFederatedCredentialRequest $request
     *
     * @return GetApplicationFederatedCredentialResponse
     */
    public function getApplicationFederatedCredential($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getApplicationFederatedCredentialWithOptions($request, $runtime);
    }

    /**
     * Queries the Developer API authorization scopes of an EIAM application.
     *
     * @param request - GetApplicationGrantScopeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetApplicationGrantScopeResponse
     *
     * @param GetApplicationGrantScopeRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return GetApplicationGrantScopeResponse
     */
    public function getApplicationGrantScopeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetApplicationGrantScope',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetApplicationGrantScopeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the Developer API authorization scopes of an EIAM application.
     *
     * @param request - GetApplicationGrantScopeRequest
     *
     * @returns GetApplicationGrantScopeResponse
     *
     * @param GetApplicationGrantScopeRequest $request
     *
     * @return GetApplicationGrantScopeResponse
     */
    public function getApplicationGrantScope($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getApplicationGrantScopeWithOptions($request, $runtime);
    }

    /**
     * Queries the account synchronization configuration of an EIAM application.
     *
     * @param request - GetApplicationProvisioningConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetApplicationProvisioningConfigResponse
     *
     * @param GetApplicationProvisioningConfigRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return GetApplicationProvisioningConfigResponse
     */
    public function getApplicationProvisioningConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetApplicationProvisioningConfig',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetApplicationProvisioningConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the account synchronization configuration of an EIAM application.
     *
     * @param request - GetApplicationProvisioningConfigRequest
     *
     * @returns GetApplicationProvisioningConfigResponse
     *
     * @param GetApplicationProvisioningConfigRequest $request
     *
     * @return GetApplicationProvisioningConfigResponse
     */
    public function getApplicationProvisioningConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getApplicationProvisioningConfigWithOptions($request, $runtime);
    }

    /**
     * Queries the account synchronization scope of an EIAM application. This scope also defines the accounts that can be queried and managed by the Developer API.
     *
     * @param request - GetApplicationProvisioningScopeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetApplicationProvisioningScopeResponse
     *
     * @param GetApplicationProvisioningScopeRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return GetApplicationProvisioningScopeResponse
     */
    public function getApplicationProvisioningScopeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetApplicationProvisioningScope',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetApplicationProvisioningScopeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the account synchronization scope of an EIAM application. This scope also defines the accounts that can be queried and managed by the Developer API.
     *
     * @param request - GetApplicationProvisioningScopeRequest
     *
     * @returns GetApplicationProvisioningScopeResponse
     *
     * @param GetApplicationProvisioningScopeRequest $request
     *
     * @return GetApplicationProvisioningScopeResponse
     */
    public function getApplicationProvisioningScope($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getApplicationProvisioningScopeWithOptions($request, $runtime);
    }

    /**
     * Queries the synchronization configuration of a specified application.
     *
     * @param request - GetApplicationProvisioningUserPrimaryOrganizationalUnitRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetApplicationProvisioningUserPrimaryOrganizationalUnitResponse
     *
     * @param GetApplicationProvisioningUserPrimaryOrganizationalUnitRequest $request
     * @param RuntimeOptions                                                 $runtime
     *
     * @return GetApplicationProvisioningUserPrimaryOrganizationalUnitResponse
     */
    public function getApplicationProvisioningUserPrimaryOrganizationalUnitWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetApplicationProvisioningUserPrimaryOrganizationalUnit',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetApplicationProvisioningUserPrimaryOrganizationalUnitResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the synchronization configuration of a specified application.
     *
     * @param request - GetApplicationProvisioningUserPrimaryOrganizationalUnitRequest
     *
     * @returns GetApplicationProvisioningUserPrimaryOrganizationalUnitResponse
     *
     * @param GetApplicationProvisioningUserPrimaryOrganizationalUnitRequest $request
     *
     * @return GetApplicationProvisioningUserPrimaryOrganizationalUnitResponse
     */
    public function getApplicationProvisioningUserPrimaryOrganizationalUnit($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getApplicationProvisioningUserPrimaryOrganizationalUnitWithOptions($request, $runtime);
    }

    /**
     * Retrieves the application role information.
     *
     * @param request - GetApplicationRoleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetApplicationRoleResponse
     *
     * @param GetApplicationRoleRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return GetApplicationRoleResponse
     */
    public function getApplicationRoleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->applicationRoleId) {
            @$query['ApplicationRoleId'] = $request->applicationRoleId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetApplicationRole',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetApplicationRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the application role information.
     *
     * @param request - GetApplicationRoleRequest
     *
     * @returns GetApplicationRoleResponse
     *
     * @param GetApplicationRoleRequest $request
     *
     * @return GetApplicationRoleResponse
     */
    public function getApplicationRole($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getApplicationRoleWithOptions($request, $runtime);
    }

    /**
     * Queries the single sign-on (SSO) configuration properties of an EIAM application.
     *
     * @param request - GetApplicationSsoConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetApplicationSsoConfigResponse
     *
     * @param GetApplicationSsoConfigRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return GetApplicationSsoConfigResponse
     */
    public function getApplicationSsoConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetApplicationSsoConfig',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetApplicationSsoConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the single sign-on (SSO) configuration properties of an EIAM application.
     *
     * @param request - GetApplicationSsoConfigRequest
     *
     * @returns GetApplicationSsoConfigResponse
     *
     * @param GetApplicationSsoConfigRequest $request
     *
     * @return GetApplicationSsoConfigResponse
     */
    public function getApplicationSsoConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getApplicationSsoConfigWithOptions($request, $runtime);
    }

    /**
     * Retrieves the details of an application template.
     *
     * @param request - GetApplicationTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetApplicationTemplateResponse
     *
     * @param GetApplicationTemplateRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return GetApplicationTemplateResponse
     */
    public function getApplicationTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationTemplateId) {
            @$query['ApplicationTemplateId'] = $request->applicationTemplateId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetApplicationTemplate',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetApplicationTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of an application template.
     *
     * @param request - GetApplicationTemplateRequest
     *
     * @returns GetApplicationTemplateResponse
     *
     * @param GetApplicationTemplateRequest $request
     *
     * @return GetApplicationTemplateResponse
     */
    public function getApplicationTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getApplicationTemplateWithOptions($request, $runtime);
    }

    /**
     * Queries the details of an authorization resource.
     *
     * @param request - GetAuthorizationResourceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAuthorizationResourceResponse
     *
     * @param GetAuthorizationResourceRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return GetAuthorizationResourceResponse
     */
    public function getAuthorizationResourceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authorizationResourceId) {
            @$query['AuthorizationResourceId'] = $request->authorizationResourceId;
        }

        if (null !== $request->authorizationRuleId) {
            @$query['AuthorizationRuleId'] = $request->authorizationRuleId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAuthorizationResource',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAuthorizationResourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of an authorization resource.
     *
     * @param request - GetAuthorizationResourceRequest
     *
     * @returns GetAuthorizationResourceResponse
     *
     * @param GetAuthorizationResourceRequest $request
     *
     * @return GetAuthorizationResourceResponse
     */
    public function getAuthorizationResource($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAuthorizationResourceWithOptions($request, $runtime);
    }

    /**
     * Queries the details of an authorization rule.
     *
     * @param request - GetAuthorizationRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAuthorizationRuleResponse
     *
     * @param GetAuthorizationRuleRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return GetAuthorizationRuleResponse
     */
    public function getAuthorizationRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authorizationRuleId) {
            @$query['AuthorizationRuleId'] = $request->authorizationRuleId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAuthorizationRule',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAuthorizationRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of an authorization rule.
     *
     * @param request - GetAuthorizationRuleRequest
     *
     * @returns GetAuthorizationRuleResponse
     *
     * @param GetAuthorizationRuleRequest $request
     *
     * @return GetAuthorizationRuleResponse
     */
    public function getAuthorizationRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAuthorizationRuleWithOptions($request, $runtime);
    }

    /**
     * Queries an authorization server.
     *
     * @param request - GetAuthorizationServerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAuthorizationServerResponse
     *
     * @param GetAuthorizationServerRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return GetAuthorizationServerResponse
     */
    public function getAuthorizationServerWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authorizationServerId) {
            @$query['AuthorizationServerId'] = $request->authorizationServerId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAuthorizationServer',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAuthorizationServerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries an authorization server.
     *
     * @param request - GetAuthorizationServerRequest
     *
     * @returns GetAuthorizationServerResponse
     *
     * @param GetAuthorizationServerRequest $request
     *
     * @return GetAuthorizationServerResponse
     */
    public function getAuthorizationServer($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAuthorizationServerWithOptions($request, $runtime);
    }

    /**
     * Retrieves the details of a brand.
     *
     * @param request - GetBrandRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetBrandResponse
     *
     * @param GetBrandRequest $request
     * @param RuntimeOptions  $runtime
     *
     * @return GetBrandResponse
     */
    public function getBrandWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->brandId) {
            @$query['BrandId'] = $request->brandId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetBrand',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetBrandResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a brand.
     *
     * @param request - GetBrandRequest
     *
     * @returns GetBrandResponse
     *
     * @param GetBrandRequest $request
     *
     * @return GetBrandResponse
     */
    public function getBrand($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getBrandWithOptions($request, $runtime);
    }

    /**
     * Queries the client public key of a specified application.
     *
     * @param request - GetClientPublicKeyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetClientPublicKeyResponse
     *
     * @param GetClientPublicKeyRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return GetClientPublicKeyResponse
     */
    public function getClientPublicKeyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->clientPublicKeyId) {
            @$query['ClientPublicKeyId'] = $request->clientPublicKeyId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetClientPublicKey',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetClientPublicKeyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the client public key of a specified application.
     *
     * @param request - GetClientPublicKeyRequest
     *
     * @returns GetClientPublicKeyResponse
     *
     * @param GetClientPublicKeyRequest $request
     *
     * @return GetClientPublicKeyResponse
     */
    public function getClientPublicKey($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getClientPublicKeyWithOptions($request, $runtime);
    }

    /**
     * Queries the resource information of a cloud account.
     *
     * @param request - GetCloudAccountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCloudAccountResponse
     *
     * @param GetCloudAccountRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return GetCloudAccountResponse
     */
    public function getCloudAccountWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cloudAccountId) {
            @$query['CloudAccountId'] = $request->cloudAccountId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCloudAccount',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetCloudAccountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the resource information of a cloud account.
     *
     * @param request - GetCloudAccountRequest
     *
     * @returns GetCloudAccountResponse
     *
     * @param GetCloudAccountRequest $request
     *
     * @return GetCloudAccountResponse
     */
    public function getCloudAccount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getCloudAccountWithOptions($request, $runtime);
    }

    /**
     * Retrieves the details of a specified cloud account resource.
     *
     * @param request - GetCloudAccountResourceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCloudAccountResourceResponse
     *
     * @param GetCloudAccountResourceRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return GetCloudAccountResourceResponse
     */
    public function getCloudAccountResourceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cloudAccountId) {
            @$query['CloudAccountId'] = $request->cloudAccountId;
        }

        if (null !== $request->cloudAccountResourceId) {
            @$query['CloudAccountResourceId'] = $request->cloudAccountResourceId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCloudAccountResource',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetCloudAccountResourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a specified cloud account resource.
     *
     * @param request - GetCloudAccountResourceRequest
     *
     * @returns GetCloudAccountResourceResponse
     *
     * @param GetCloudAccountResourceRequest $request
     *
     * @return GetCloudAccountResourceResponse
     */
    public function getCloudAccountResource($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getCloudAccountResourceWithOptions($request, $runtime);
    }

    /**
     * Queries the information about a cloud role resource.
     *
     * @param request - GetCloudAccountRoleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCloudAccountRoleResponse
     *
     * @param GetCloudAccountRoleRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return GetCloudAccountRoleResponse
     */
    public function getCloudAccountRoleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cloudAccountId) {
            @$query['CloudAccountId'] = $request->cloudAccountId;
        }

        if (null !== $request->cloudAccountRoleId) {
            @$query['CloudAccountRoleId'] = $request->cloudAccountRoleId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCloudAccountRole',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetCloudAccountRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the information about a cloud role resource.
     *
     * @param request - GetCloudAccountRoleRequest
     *
     * @returns GetCloudAccountRoleResponse
     *
     * @param GetCloudAccountRoleRequest $request
     *
     * @return GetCloudAccountRoleResponse
     */
    public function getCloudAccountRole($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getCloudAccountRoleWithOptions($request, $runtime);
    }

    /**
     * Queries permission templates.
     *
     * @param request - GetCloudPermissionTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCloudPermissionTemplateResponse
     *
     * @param GetCloudPermissionTemplateRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return GetCloudPermissionTemplateResponse
     */
    public function getCloudPermissionTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cloudAccountId) {
            @$query['CloudAccountId'] = $request->cloudAccountId;
        }

        if (null !== $request->cloudPermissionTemplateId) {
            @$query['CloudPermissionTemplateId'] = $request->cloudPermissionTemplateId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCloudPermissionTemplate',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetCloudPermissionTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries permission templates.
     *
     * @param request - GetCloudPermissionTemplateRequest
     *
     * @returns GetCloudPermissionTemplateResponse
     *
     * @param GetCloudPermissionTemplateRequest $request
     *
     * @return GetCloudPermissionTemplateResponse
     */
    public function getCloudPermissionTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getCloudPermissionTemplateWithOptions($request, $runtime);
    }

    /**
     * Retrieves a conditional access policy.
     *
     * @remarks
     * Queries a conditional access policy.
     *
     * @param request - GetConditionalAccessPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetConditionalAccessPolicyResponse
     *
     * @param GetConditionalAccessPolicyRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return GetConditionalAccessPolicyResponse
     */
    public function getConditionalAccessPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->conditionalAccessPolicyId) {
            @$query['ConditionalAccessPolicyId'] = $request->conditionalAccessPolicyId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetConditionalAccessPolicy',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetConditionalAccessPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a conditional access policy.
     *
     * @remarks
     * Queries a conditional access policy.
     *
     * @param request - GetConditionalAccessPolicyRequest
     *
     * @returns GetConditionalAccessPolicyResponse
     *
     * @param GetConditionalAccessPolicyRequest $request
     *
     * @return GetConditionalAccessPolicyResponse
     */
    public function getConditionalAccessPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getConditionalAccessPolicyWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a credential resource.
     *
     * @param request - GetCredentialRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCredentialResponse
     *
     * @param GetCredentialRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return GetCredentialResponse
     */
    public function getCredentialWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->credentialId) {
            @$query['CredentialId'] = $request->credentialId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCredential',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetCredentialResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a credential resource.
     *
     * @param request - GetCredentialRequest
     *
     * @returns GetCredentialResponse
     *
     * @param GetCredentialRequest $request
     *
     * @return GetCredentialResponse
     */
    public function getCredential($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getCredentialWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a credential provider.
     *
     * @param request - GetCredentialProviderRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCredentialProviderResponse
     *
     * @param GetCredentialProviderRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return GetCredentialProviderResponse
     */
    public function getCredentialProviderWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->credentialProviderId) {
            @$query['CredentialProviderId'] = $request->credentialProviderId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCredentialProvider',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetCredentialProviderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a credential provider.
     *
     * @param request - GetCredentialProviderRequest
     *
     * @returns GetCredentialProviderResponse
     *
     * @param GetCredentialProviderRequest $request
     *
     * @return GetCredentialProviderResponse
     */
    public function getCredentialProvider($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getCredentialProviderWithOptions($request, $runtime);
    }

    /**
     * Retrieves the extended field information.
     *
     * @param request - GetCustomFieldRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCustomFieldResponse
     *
     * @param GetCustomFieldRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return GetCustomFieldResponse
     */
    public function getCustomFieldWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->fieldId) {
            @$query['FieldId'] = $request->fieldId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCustomField',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetCustomFieldResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the extended field information.
     *
     * @param request - GetCustomFieldRequest
     *
     * @returns GetCustomFieldResponse
     *
     * @param GetCustomFieldRequest $request
     *
     * @return GetCustomFieldResponse
     */
    public function getCustomField($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getCustomFieldWithOptions($request, $runtime);
    }

    /**
     * Retrieves a custom privacy policy.
     *
     * @param request - GetCustomPrivacyPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCustomPrivacyPolicyResponse
     *
     * @param GetCustomPrivacyPolicyRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return GetCustomPrivacyPolicyResponse
     */
    public function getCustomPrivacyPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->customPrivacyPolicyId) {
            @$query['CustomPrivacyPolicyId'] = $request->customPrivacyPolicyId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCustomPrivacyPolicy',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetCustomPrivacyPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a custom privacy policy.
     *
     * @param request - GetCustomPrivacyPolicyRequest
     *
     * @returns GetCustomPrivacyPolicyResponse
     *
     * @param GetCustomPrivacyPolicyRequest $request
     *
     * @return GetCustomPrivacyPolicyResponse
     */
    public function getCustomPrivacyPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getCustomPrivacyPolicyWithOptions($request, $runtime);
    }

    /**
     * Retrieves information about a domain name for an EIAM instance.
     *
     * @param request - GetDomainRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDomainResponse
     *
     * @param GetDomainRequest $request
     * @param RuntimeOptions   $runtime
     *
     * @return GetDomainResponse
     */
    public function getDomainWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->domainId) {
            @$query['DomainId'] = $request->domainId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetDomain',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetDomainResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves information about a domain name for an EIAM instance.
     *
     * @param request - GetDomainRequest
     *
     * @returns GetDomainResponse
     *
     * @param GetDomainRequest $request
     *
     * @return GetDomainResponse
     */
    public function getDomain($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getDomainWithOptions($request, $runtime);
    }

    /**
     * Queries the DNS challenge records of a specified EIAM domain name. The generated records are used to verify the ownership of the domain name.
     *
     * @param request - GetDomainDnsChallengeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDomainDnsChallengeResponse
     *
     * @param GetDomainDnsChallengeRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return GetDomainDnsChallengeResponse
     */
    public function getDomainDnsChallengeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->domain) {
            @$query['Domain'] = $request->domain;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetDomainDnsChallenge',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetDomainDnsChallengeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the DNS challenge records of a specified EIAM domain name. The generated records are used to verify the ownership of the domain name.
     *
     * @param request - GetDomainDnsChallengeRequest
     *
     * @returns GetDomainDnsChallengeResponse
     *
     * @param GetDomainDnsChallengeRequest $request
     *
     * @return GetDomainDnsChallengeResponse
     */
    public function getDomainDnsChallenge($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getDomainDnsChallengeWithOptions($request, $runtime);
    }

    /**
     * Retrieves a federated trust source.
     *
     * @param request - GetFederatedCredentialProviderRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetFederatedCredentialProviderResponse
     *
     * @param GetFederatedCredentialProviderRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return GetFederatedCredentialProviderResponse
     */
    public function getFederatedCredentialProviderWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->federatedCredentialProviderId) {
            @$query['FederatedCredentialProviderId'] = $request->federatedCredentialProviderId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetFederatedCredentialProvider',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetFederatedCredentialProviderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a federated trust source.
     *
     * @param request - GetFederatedCredentialProviderRequest
     *
     * @returns GetFederatedCredentialProviderResponse
     *
     * @param GetFederatedCredentialProviderRequest $request
     *
     * @return GetFederatedCredentialProviderResponse
     */
    public function getFederatedCredentialProvider($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getFederatedCredentialProviderWithOptions($request, $runtime);
    }

    /**
     * Queries the forgot password policy for a specified EIAM instance.
     *
     * @param request - GetForgetPasswordConfigurationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetForgetPasswordConfigurationResponse
     *
     * @param GetForgetPasswordConfigurationRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return GetForgetPasswordConfigurationResponse
     */
    public function getForgetPasswordConfigurationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetForgetPasswordConfiguration',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetForgetPasswordConfigurationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the forgot password policy for a specified EIAM instance.
     *
     * @param request - GetForgetPasswordConfigurationRequest
     *
     * @returns GetForgetPasswordConfigurationResponse
     *
     * @param GetForgetPasswordConfigurationRequest $request
     *
     * @return GetForgetPasswordConfigurationResponse
     */
    public function getForgetPasswordConfiguration($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getForgetPasswordConfigurationWithOptions($request, $runtime);
    }

    /**
     * Queries the permission template for the global cloud account system role.
     *
     * @param request - GetGlobalCloudAccountSystemRolePolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetGlobalCloudAccountSystemRolePolicyResponse
     *
     * @param GetGlobalCloudAccountSystemRolePolicyRequest $request
     * @param RuntimeOptions                               $runtime
     *
     * @return GetGlobalCloudAccountSystemRolePolicyResponse
     */
    public function getGlobalCloudAccountSystemRolePolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'GetGlobalCloudAccountSystemRolePolicy',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetGlobalCloudAccountSystemRolePolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the permission template for the global cloud account system role.
     *
     * @param request - GetGlobalCloudAccountSystemRolePolicyRequest
     *
     * @returns GetGlobalCloudAccountSystemRolePolicyResponse
     *
     * @param GetGlobalCloudAccountSystemRolePolicyRequest $request
     *
     * @return GetGlobalCloudAccountSystemRolePolicyResponse
     */
    public function getGlobalCloudAccountSystemRolePolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getGlobalCloudAccountSystemRolePolicyWithOptions($request, $runtime);
    }

    /**
     * Queries the details of an EIAM account group.
     *
     * @param request - GetGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetGroupResponse
     *
     * @param GetGroupRequest $request
     * @param RuntimeOptions  $runtime
     *
     * @return GetGroupResponse
     */
    public function getGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetGroup',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of an EIAM account group.
     *
     * @param request - GetGroupRequest
     *
     * @returns GetGroupResponse
     *
     * @param GetGroupRequest $request
     *
     * @return GetGroupResponse
     */
    public function getGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getGroupWithOptions($request, $runtime);
    }

    /**
     * Retrieves the identity provider.
     *
     * @param request - GetIdentityProviderRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetIdentityProviderResponse
     *
     * @param GetIdentityProviderRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return GetIdentityProviderResponse
     */
    public function getIdentityProviderWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->identityProviderId) {
            @$query['IdentityProviderId'] = $request->identityProviderId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetIdentityProvider',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetIdentityProviderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the identity provider.
     *
     * @param request - GetIdentityProviderRequest
     *
     * @returns GetIdentityProviderResponse
     *
     * @param GetIdentityProviderRequest $request
     *
     * @return GetIdentityProviderResponse
     */
    public function getIdentityProvider($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getIdentityProviderWithOptions($request, $runtime);
    }

    /**
     * Retrieves the advanced configuration information.
     *
     * @param request - GetIdentityProviderAdvancedConfigurationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetIdentityProviderAdvancedConfigurationResponse
     *
     * @param GetIdentityProviderAdvancedConfigurationRequest $request
     * @param RuntimeOptions                                  $runtime
     *
     * @return GetIdentityProviderAdvancedConfigurationResponse
     */
    public function getIdentityProviderAdvancedConfigurationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->identityProviderId) {
            @$query['IdentityProviderId'] = $request->identityProviderId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetIdentityProviderAdvancedConfiguration',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetIdentityProviderAdvancedConfigurationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the advanced configuration information.
     *
     * @param request - GetIdentityProviderAdvancedConfigurationRequest
     *
     * @returns GetIdentityProviderAdvancedConfigurationResponse
     *
     * @param GetIdentityProviderAdvancedConfigurationRequest $request
     *
     * @return GetIdentityProviderAdvancedConfigurationResponse
     */
    public function getIdentityProviderAdvancedConfiguration($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getIdentityProviderAdvancedConfigurationWithOptions($request, $runtime);
    }

    /**
     * Retrieves an IdP status check job.
     *
     * @param request - GetIdentityProviderStatusCheckJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetIdentityProviderStatusCheckJobResponse
     *
     * @param GetIdentityProviderStatusCheckJobRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return GetIdentityProviderStatusCheckJobResponse
     */
    public function getIdentityProviderStatusCheckJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->identityProviderId) {
            @$query['IdentityProviderId'] = $request->identityProviderId;
        }

        if (null !== $request->identityProviderStatusCheckJobId) {
            @$query['IdentityProviderStatusCheckJobId'] = $request->identityProviderStatusCheckJobId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetIdentityProviderStatusCheckJob',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetIdentityProviderStatusCheckJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves an IdP status check job.
     *
     * @param request - GetIdentityProviderStatusCheckJobRequest
     *
     * @returns GetIdentityProviderStatusCheckJobResponse
     *
     * @param GetIdentityProviderStatusCheckJobRequest $request
     *
     * @return GetIdentityProviderStatusCheckJobResponse
     */
    public function getIdentityProviderStatusCheckJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getIdentityProviderStatusCheckJobWithOptions($request, $runtime);
    }

    /**
     * Retrieves the IdP inbound synchronization configuration.
     *
     * @param request - GetIdentityProviderUdPullConfigurationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetIdentityProviderUdPullConfigurationResponse
     *
     * @param GetIdentityProviderUdPullConfigurationRequest $request
     * @param RuntimeOptions                                $runtime
     *
     * @return GetIdentityProviderUdPullConfigurationResponse
     */
    public function getIdentityProviderUdPullConfigurationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->identityProviderId) {
            @$query['IdentityProviderId'] = $request->identityProviderId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetIdentityProviderUdPullConfiguration',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetIdentityProviderUdPullConfigurationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the IdP inbound synchronization configuration.
     *
     * @param request - GetIdentityProviderUdPullConfigurationRequest
     *
     * @returns GetIdentityProviderUdPullConfigurationResponse
     *
     * @param GetIdentityProviderUdPullConfigurationRequest $request
     *
     * @return GetIdentityProviderUdPullConfigurationResponse
     */
    public function getIdentityProviderUdPullConfiguration($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getIdentityProviderUdPullConfigurationWithOptions($request, $runtime);
    }

    /**
     * Retrieves the outbound synchronization configuration of an IdP.
     *
     * @param request - GetIdentityProviderUdPushConfigurationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetIdentityProviderUdPushConfigurationResponse
     *
     * @param GetIdentityProviderUdPushConfigurationRequest $request
     * @param RuntimeOptions                                $runtime
     *
     * @return GetIdentityProviderUdPushConfigurationResponse
     */
    public function getIdentityProviderUdPushConfigurationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->identityProviderId) {
            @$query['IdentityProviderId'] = $request->identityProviderId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetIdentityProviderUdPushConfiguration',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetIdentityProviderUdPushConfigurationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the outbound synchronization configuration of an IdP.
     *
     * @param request - GetIdentityProviderUdPushConfigurationRequest
     *
     * @returns GetIdentityProviderUdPushConfigurationResponse
     *
     * @param GetIdentityProviderUdPushConfigurationRequest $request
     *
     * @return GetIdentityProviderUdPushConfigurationResponse
     */
    public function getIdentityProviderUdPushConfiguration($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getIdentityProviderUdPushConfigurationWithOptions($request, $runtime);
    }

    /**
     * Queries the details of an EIAM instance.
     *
     * @param request - GetInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetInstanceResponse
     *
     * @param GetInstanceRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return GetInstanceResponse
     */
    public function getInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetInstance',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of an EIAM instance.
     *
     * @param request - GetInstanceRequest
     *
     * @returns GetInstanceResponse
     *
     * @param GetInstanceRequest $request
     *
     * @return GetInstanceResponse
     */
    public function getInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getInstanceWithOptions($request, $runtime);
    }

    /**
     * Queries the instance control elements.
     *
     * @param request - GetInstanceControlConfigurationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetInstanceControlConfigurationResponse
     *
     * @param GetInstanceControlConfigurationRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return GetInstanceControlConfigurationResponse
     */
    public function getInstanceControlConfigurationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->elementName) {
            @$query['ElementName'] = $request->elementName;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetInstanceControlConfiguration',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetInstanceControlConfigurationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the instance control elements.
     *
     * @param request - GetInstanceControlConfigurationRequest
     *
     * @returns GetInstanceControlConfigurationResponse
     *
     * @param GetInstanceControlConfigurationRequest $request
     *
     * @return GetInstanceControlConfigurationResponse
     */
    public function getInstanceControlConfiguration($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getInstanceControlConfigurationWithOptions($request, $runtime);
    }

    /**
     * Retrieves the language and time zone information of an instance.
     *
     * @param request - GetInstanceGlobalizationConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetInstanceGlobalizationConfigResponse
     *
     * @param GetInstanceGlobalizationConfigRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return GetInstanceGlobalizationConfigResponse
     */
    public function getInstanceGlobalizationConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetInstanceGlobalizationConfig',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetInstanceGlobalizationConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the language and time zone information of an instance.
     *
     * @param request - GetInstanceGlobalizationConfigRequest
     *
     * @returns GetInstanceGlobalizationConfigResponse
     *
     * @param GetInstanceGlobalizationConfigRequest $request
     *
     * @return GetInstanceGlobalizationConfigResponse
     */
    public function getInstanceGlobalizationConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getInstanceGlobalizationConfigWithOptions($request, $runtime);
    }

    /**
     * Queries the active license information of an instance.
     *
     * @remarks
     * Make sure that the instance is no longer in use. After an EIAM instance is deleted, all related data is deleted.
     *
     * @param request - GetInstanceLicenseRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetInstanceLicenseResponse
     *
     * @param GetInstanceLicenseRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return GetInstanceLicenseResponse
     */
    public function getInstanceLicenseWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetInstanceLicense',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetInstanceLicenseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the active license information of an instance.
     *
     * @remarks
     * Make sure that the instance is no longer in use. After an EIAM instance is deleted, all related data is deleted.
     *
     * @param request - GetInstanceLicenseRequest
     *
     * @returns GetInstanceLicenseResponse
     *
     * @param GetInstanceLicenseRequest $request
     *
     * @return GetInstanceLicenseResponse
     */
    public function getInstanceLicense($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getInstanceLicenseWithOptions($request, $runtime);
    }

    /**
     * Retrieves information about all modules under a level-1 module.
     *
     * @param request - GetInstanceModuleInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetInstanceModuleInfoResponse
     *
     * @param GetInstanceModuleInfoRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return GetInstanceModuleInfoResponse
     */
    public function getInstanceModuleInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->moduleKey) {
            @$query['ModuleKey'] = $request->moduleKey;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetInstanceModuleInfo',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetInstanceModuleInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves information about all modules under a level-1 module.
     *
     * @param request - GetInstanceModuleInfoRequest
     *
     * @returns GetInstanceModuleInfoResponse
     *
     * @param GetInstanceModuleInfoRequest $request
     *
     * @return GetInstanceModuleInfoResponse
     */
    public function getInstanceModuleInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getInstanceModuleInfoWithOptions($request, $runtime);
    }

    /**
     * Retrieves a single type of quota for an instance.
     *
     * @param request - GetInstanceQuotaRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetInstanceQuotaResponse
     *
     * @param GetInstanceQuotaRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return GetInstanceQuotaResponse
     */
    public function getInstanceQuotaWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->quotaKey) {
            @$query['QuotaKey'] = $request->quotaKey;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetInstanceQuota',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetInstanceQuotaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a single type of quota for an instance.
     *
     * @param request - GetInstanceQuotaRequest
     *
     * @returns GetInstanceQuotaResponse
     *
     * @param GetInstanceQuotaRequest $request
     *
     * @return GetInstanceQuotaResponse
     */
    public function getInstanceQuota($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getInstanceQuotaWithOptions($request, $runtime);
    }

    /**
     * Retrieves the trial status of an instance.
     *
     * @param request - GetInstanceTrialStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetInstanceTrialStatusResponse
     *
     * @param GetInstanceTrialStatusRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return GetInstanceTrialStatusResponse
     */
    public function getInstanceTrialStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetInstanceTrialStatus',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetInstanceTrialStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the trial status of an instance.
     *
     * @param request - GetInstanceTrialStatusRequest
     *
     * @returns GetInstanceTrialStatusResponse
     *
     * @param GetInstanceTrialStatusRequest $request
     *
     * @return GetInstanceTrialStatusResponse
     */
    public function getInstanceTrialStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getInstanceTrialStatusWithOptions($request, $runtime);
    }

    /**
     * Queries resource synchronization tasks.
     *
     * @param request - GetInventorySynchronizationJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetInventorySynchronizationJobResponse
     *
     * @param GetInventorySynchronizationJobRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return GetInventorySynchronizationJobResponse
     */
    public function getInventorySynchronizationJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->inventorySynchronizationJobId) {
            @$query['InventorySynchronizationJobId'] = $request->inventorySynchronizationJobId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetInventorySynchronizationJob',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetInventorySynchronizationJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries resource synchronization tasks.
     *
     * @param request - GetInventorySynchronizationJobRequest
     *
     * @returns GetInventorySynchronizationJobResponse
     *
     * @param GetInventorySynchronizationJobRequest $request
     *
     * @return GetInventorySynchronizationJobResponse
     */
    public function getInventorySynchronizationJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getInventorySynchronizationJobWithOptions($request, $runtime);
    }

    /**
     * Sets the post-logon redirect application for a brand.
     *
     * @param request - GetLoginRedirectApplicationForBrandRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetLoginRedirectApplicationForBrandResponse
     *
     * @param GetLoginRedirectApplicationForBrandRequest $request
     * @param RuntimeOptions                             $runtime
     *
     * @return GetLoginRedirectApplicationForBrandResponse
     */
    public function getLoginRedirectApplicationForBrandWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->brandId) {
            @$query['BrandId'] = $request->brandId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetLoginRedirectApplicationForBrand',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetLoginRedirectApplicationForBrandResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets the post-logon redirect application for a brand.
     *
     * @param request - GetLoginRedirectApplicationForBrandRequest
     *
     * @returns GetLoginRedirectApplicationForBrandResponse
     *
     * @param GetLoginRedirectApplicationForBrandRequest $request
     *
     * @return GetLoginRedirectApplicationForBrandResponse
     */
    public function getLoginRedirectApplicationForBrand($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getLoginRedirectApplicationForBrandWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a specified network access endpoint.
     *
     * @param request - GetNetworkAccessEndpointRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetNetworkAccessEndpointResponse
     *
     * @param GetNetworkAccessEndpointRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return GetNetworkAccessEndpointResponse
     */
    public function getNetworkAccessEndpointWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->networkAccessEndpointId) {
            @$query['NetworkAccessEndpointId'] = $request->networkAccessEndpointId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetNetworkAccessEndpoint',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetNetworkAccessEndpointResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a specified network access endpoint.
     *
     * @param request - GetNetworkAccessEndpointRequest
     *
     * @returns GetNetworkAccessEndpointResponse
     *
     * @param GetNetworkAccessEndpointRequest $request
     *
     * @return GetNetworkAccessEndpointResponse
     */
    public function getNetworkAccessEndpoint($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getNetworkAccessEndpointWithOptions($request, $runtime);
    }

    /**
     * Retrieves a network zone object.
     *
     * @param request - GetNetworkZoneRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetNetworkZoneResponse
     *
     * @param GetNetworkZoneRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return GetNetworkZoneResponse
     */
    public function getNetworkZoneWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->networkZoneId) {
            @$query['NetworkZoneId'] = $request->networkZoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetNetworkZone',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetNetworkZoneResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a network zone object.
     *
     * @param request - GetNetworkZoneRequest
     *
     * @returns GetNetworkZoneResponse
     *
     * @param GetNetworkZoneRequest $request
     *
     * @return GetNetworkZoneResponse
     */
    public function getNetworkZone($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getNetworkZoneWithOptions($request, $runtime);
    }

    /**
     * Queries the information of an EIAM organization.
     *
     * @param request - GetOrganizationalUnitRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetOrganizationalUnitResponse
     *
     * @param GetOrganizationalUnitRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return GetOrganizationalUnitResponse
     */
    public function getOrganizationalUnitWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->organizationalUnitId) {
            @$query['OrganizationalUnitId'] = $request->organizationalUnitId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetOrganizationalUnit',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetOrganizationalUnitResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the information of an EIAM organization.
     *
     * @param request - GetOrganizationalUnitRequest
     *
     * @returns GetOrganizationalUnitResponse
     *
     * @param GetOrganizationalUnitRequest $request
     *
     * @return GetOrganizationalUnitResponse
     */
    public function getOrganizationalUnit($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getOrganizationalUnitWithOptions($request, $runtime);
    }

    /**
     * Retrieves the password complexity policy for a specified EIAM instance.
     *
     * @param request - GetPasswordComplexityConfigurationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPasswordComplexityConfigurationResponse
     *
     * @param GetPasswordComplexityConfigurationRequest $request
     * @param RuntimeOptions                            $runtime
     *
     * @return GetPasswordComplexityConfigurationResponse
     */
    public function getPasswordComplexityConfigurationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetPasswordComplexityConfiguration',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetPasswordComplexityConfigurationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the password complexity policy for a specified EIAM instance.
     *
     * @param request - GetPasswordComplexityConfigurationRequest
     *
     * @returns GetPasswordComplexityConfigurationResponse
     *
     * @param GetPasswordComplexityConfigurationRequest $request
     *
     * @return GetPasswordComplexityConfigurationResponse
     */
    public function getPasswordComplexityConfiguration($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getPasswordComplexityConfigurationWithOptions($request, $runtime);
    }

    /**
     * Queries the password expiration policy for a specified EIAM instance.
     *
     * @param request - GetPasswordExpirationConfigurationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPasswordExpirationConfigurationResponse
     *
     * @param GetPasswordExpirationConfigurationRequest $request
     * @param RuntimeOptions                            $runtime
     *
     * @return GetPasswordExpirationConfigurationResponse
     */
    public function getPasswordExpirationConfigurationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetPasswordExpirationConfiguration',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetPasswordExpirationConfigurationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the password expiration policy for a specified EIAM instance.
     *
     * @param request - GetPasswordExpirationConfigurationRequest
     *
     * @returns GetPasswordExpirationConfigurationResponse
     *
     * @param GetPasswordExpirationConfigurationRequest $request
     *
     * @return GetPasswordExpirationConfigurationResponse
     */
    public function getPasswordExpirationConfiguration($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getPasswordExpirationConfigurationWithOptions($request, $runtime);
    }

    /**
     * Queries the password history policy of a specified EIAM instance.
     *
     * @param request - GetPasswordHistoryConfigurationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPasswordHistoryConfigurationResponse
     *
     * @param GetPasswordHistoryConfigurationRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return GetPasswordHistoryConfigurationResponse
     */
    public function getPasswordHistoryConfigurationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetPasswordHistoryConfiguration',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetPasswordHistoryConfigurationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the password history policy of a specified EIAM instance.
     *
     * @param request - GetPasswordHistoryConfigurationRequest
     *
     * @returns GetPasswordHistoryConfigurationResponse
     *
     * @param GetPasswordHistoryConfigurationRequest $request
     *
     * @return GetPasswordHistoryConfigurationResponse
     */
    public function getPasswordHistoryConfiguration($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getPasswordHistoryConfigurationWithOptions($request, $runtime);
    }

    /**
     * Queries the EIAM password initialization policy.
     *
     * @param request - GetPasswordInitializationConfigurationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPasswordInitializationConfigurationResponse
     *
     * @param GetPasswordInitializationConfigurationRequest $request
     * @param RuntimeOptions                                $runtime
     *
     * @return GetPasswordInitializationConfigurationResponse
     */
    public function getPasswordInitializationConfigurationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetPasswordInitializationConfiguration',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetPasswordInitializationConfigurationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the EIAM password initialization policy.
     *
     * @param request - GetPasswordInitializationConfigurationRequest
     *
     * @returns GetPasswordInitializationConfigurationResponse
     *
     * @param GetPasswordInitializationConfigurationRequest $request
     *
     * @return GetPasswordInitializationConfigurationResponse
     */
    public function getPasswordInitializationConfiguration($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getPasswordInitializationConfigurationWithOptions($request, $runtime);
    }

    /**
     * Queries the scope permissions of a specified resource server.
     *
     * @param request - GetResourceServerScopeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetResourceServerScopeResponse
     *
     * @param GetResourceServerScopeRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return GetResourceServerScopeResponse
     */
    public function getResourceServerScopeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->resourceServerScopeId) {
            @$query['ResourceServerScopeId'] = $request->resourceServerScopeId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetResourceServerScope',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetResourceServerScopeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the scope permissions of a specified resource server.
     *
     * @param request - GetResourceServerScopeRequest
     *
     * @returns GetResourceServerScopeResponse
     *
     * @param GetResourceServerScopeRequest $request
     *
     * @return GetResourceServerScopeResponse
     */
    public function getResourceServerScope($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getResourceServerScopeWithOptions($request, $runtime);
    }

    /**
     * Queries the root organization information of EIAM.
     *
     * @param request - GetRootOrganizationalUnitRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetRootOrganizationalUnitResponse
     *
     * @param GetRootOrganizationalUnitRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return GetRootOrganizationalUnitResponse
     */
    public function getRootOrganizationalUnitWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetRootOrganizationalUnit',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetRootOrganizationalUnitResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the root organization information of EIAM.
     *
     * @param request - GetRootOrganizationalUnitRequest
     *
     * @returns GetRootOrganizationalUnitResponse
     *
     * @param GetRootOrganizationalUnitRequest $request
     *
     * @return GetRootOrganizationalUnitResponse
     */
    public function getRootOrganizationalUnit($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getRootOrganizationalUnitWithOptions($request, $runtime);
    }

    /**
     * Retrieves the service quota.
     *
     * @param request - GetServiceQuotaRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetServiceQuotaResponse
     *
     * @param GetServiceQuotaRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return GetServiceQuotaResponse
     */
    public function getServiceQuotaWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->quotaType) {
            @$query['QuotaType'] = $request->quotaType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetServiceQuota',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetServiceQuotaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the service quota.
     *
     * @param request - GetServiceQuotaRequest
     *
     * @returns GetServiceQuotaResponse
     *
     * @param GetServiceQuotaRequest $request
     *
     * @return GetServiceQuotaResponse
     */
    public function getServiceQuota($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getServiceQuotaWithOptions($request, $runtime);
    }

    /**
     * Obtains the information about a single synchronization job.
     *
     * @param request - GetSynchronizationJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSynchronizationJobResponse
     *
     * @param GetSynchronizationJobRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return GetSynchronizationJobResponse
     */
    public function getSynchronizationJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->synchronizationJobId) {
            @$query['SynchronizationJobId'] = $request->synchronizationJobId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetSynchronizationJob',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetSynchronizationJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Obtains the information about a single synchronization job.
     *
     * @param request - GetSynchronizationJobRequest
     *
     * @returns GetSynchronizationJobResponse
     *
     * @param GetSynchronizationJobRequest $request
     *
     * @return GetSynchronizationJobResponse
     */
    public function getSynchronizationJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getSynchronizationJobWithOptions($request, $runtime);
    }

    /**
     * Queries the trusted origins in a specified EIAM instance.
     *
     * @remarks
     * Queries the trusted origins in a specified EIAM instance.
     *
     * @param request - GetTrustedOriginRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetTrustedOriginResponse
     *
     * @param GetTrustedOriginRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return GetTrustedOriginResponse
     */
    public function getTrustedOriginWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->trustedOriginId) {
            @$query['TrustedOriginId'] = $request->trustedOriginId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetTrustedOrigin',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetTrustedOriginResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the trusted origins in a specified EIAM instance.
     *
     * @remarks
     * Queries the trusted origins in a specified EIAM instance.
     *
     * @param request - GetTrustedOriginRequest
     *
     * @returns GetTrustedOriginResponse
     *
     * @param GetTrustedOriginRequest $request
     *
     * @return GetTrustedOriginResponse
     */
    public function getTrustedOrigin($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getTrustedOriginWithOptions($request, $runtime);
    }

    /**
     * Queries the details of an EIAM account.
     *
     * @param request - GetUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetUserResponse
     *
     * @param GetUserRequest $request
     * @param RuntimeOptions $runtime
     *
     * @return GetUserResponse
     */
    public function getUserWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetUser',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of an EIAM account.
     *
     * @param request - GetUserRequest
     *
     * @returns GetUserResponse
     *
     * @param GetUserRequest $request
     *
     * @return GetUserResponse
     */
    public function getUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getUserWithOptions($request, $runtime);
    }

    /**
     * Lists invocation events.
     *
     * @param request - ListActionTrackEventTypesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListActionTrackEventTypesResponse
     *
     * @param ListActionTrackEventTypesRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return ListActionTrackEventTypesResponse
     */
    public function listActionTrackEventTypesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->previousToken) {
            @$query['PreviousToken'] = $request->previousToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListActionTrackEventTypes',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListActionTrackEventTypesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists invocation events.
     *
     * @param request - ListActionTrackEventTypesRequest
     *
     * @returns ListActionTrackEventTypesResponse
     *
     * @param ListActionTrackEventTypesRequest $request
     *
     * @return ListActionTrackEventTypesResponse
     */
    public function listActionTrackEventTypes($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listActionTrackEventTypesWithOptions($request, $runtime);
    }

    /**
     * Queries the list of application accounts for an application by using paging.
     *
     * @param request - ListApplicationAccountsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListApplicationAccountsResponse
     *
     * @param ListApplicationAccountsRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return ListApplicationAccountsResponse
     */
    public function listApplicationAccountsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListApplicationAccounts',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListApplicationAccountsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of application accounts for an application by using paging.
     *
     * @param request - ListApplicationAccountsRequest
     *
     * @returns ListApplicationAccountsResponse
     *
     * @param ListApplicationAccountsRequest $request
     *
     * @return ListApplicationAccountsResponse
     */
    public function listApplicationAccounts($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listApplicationAccountsWithOptions($request, $runtime);
    }

    /**
     * Queries all accounts of a specified user under the current application.
     *
     * @remarks
     * This operation queries only the direct permissions of the organization, which are the applications directly assigned to the organization. When you call this operation, you can use the **ApplicationIds** parameter to filter applications.
     *
     * @param request - ListApplicationAccountsForUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListApplicationAccountsForUserResponse
     *
     * @param ListApplicationAccountsForUserRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return ListApplicationAccountsForUserResponse
     */
    public function listApplicationAccountsForUserWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListApplicationAccountsForUser',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListApplicationAccountsForUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries all accounts of a specified user under the current application.
     *
     * @remarks
     * This operation queries only the direct permissions of the organization, which are the applications directly assigned to the organization. When you call this operation, you can use the **ApplicationIds** parameter to filter applications.
     *
     * @param request - ListApplicationAccountsForUserRequest
     *
     * @returns ListApplicationAccountsForUserResponse
     *
     * @param ListApplicationAccountsForUserRequest $request
     *
     * @return ListApplicationAccountsForUserResponse
     */
    public function listApplicationAccountsForUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listApplicationAccountsForUserWithOptions($request, $runtime);
    }

    /**
     * Queries all client secrets for an EIAM application. The key data in the response is masked. To obtain an unmasked key, call the ObtainApplicationClientSecret operation.
     *
     * @param request - ListApplicationClientSecretsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListApplicationClientSecretsResponse
     *
     * @param ListApplicationClientSecretsRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return ListApplicationClientSecretsResponse
     */
    public function listApplicationClientSecretsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListApplicationClientSecrets',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListApplicationClientSecretsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries all client secrets for an EIAM application. The key data in the response is masked. To obtain an unmasked key, call the ObtainApplicationClientSecret operation.
     *
     * @param request - ListApplicationClientSecretsRequest
     *
     * @returns ListApplicationClientSecretsResponse
     *
     * @param ListApplicationClientSecretsRequest $request
     *
     * @return ListApplicationClientSecretsResponse
     */
    public function listApplicationClientSecrets($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listApplicationClientSecretsWithOptions($request, $runtime);
    }

    /**
     * Queries the list of application federated credentials.
     *
     * @param request - ListApplicationFederatedCredentialsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListApplicationFederatedCredentialsResponse
     *
     * @param ListApplicationFederatedCredentialsRequest $request
     * @param RuntimeOptions                             $runtime
     *
     * @return ListApplicationFederatedCredentialsResponse
     */
    public function listApplicationFederatedCredentialsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationFederatedCredentialType) {
            @$query['ApplicationFederatedCredentialType'] = $request->applicationFederatedCredentialType;
        }

        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->previousToken) {
            @$query['PreviousToken'] = $request->previousToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListApplicationFederatedCredentials',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListApplicationFederatedCredentialsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of application federated credentials.
     *
     * @param request - ListApplicationFederatedCredentialsRequest
     *
     * @returns ListApplicationFederatedCredentialsResponse
     *
     * @param ListApplicationFederatedCredentialsRequest $request
     *
     * @return ListApplicationFederatedCredentialsResponse
     */
    public function listApplicationFederatedCredentials($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listApplicationFederatedCredentialsWithOptions($request, $runtime);
    }

    /**
     * Queries a list of application federated credentials based on the federated trust source ID.
     *
     * @param request - ListApplicationFederatedCredentialsForProviderRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListApplicationFederatedCredentialsForProviderResponse
     *
     * @param ListApplicationFederatedCredentialsForProviderRequest $request
     * @param RuntimeOptions                                        $runtime
     *
     * @return ListApplicationFederatedCredentialsForProviderResponse
     */
    public function listApplicationFederatedCredentialsForProviderWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->federatedCredentialProviderId) {
            @$query['FederatedCredentialProviderId'] = $request->federatedCredentialProviderId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->previousToken) {
            @$query['PreviousToken'] = $request->previousToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListApplicationFederatedCredentialsForProvider',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListApplicationFederatedCredentialsForProviderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of application federated credentials based on the federated trust source ID.
     *
     * @param request - ListApplicationFederatedCredentialsForProviderRequest
     *
     * @returns ListApplicationFederatedCredentialsForProviderResponse
     *
     * @param ListApplicationFederatedCredentialsForProviderRequest $request
     *
     * @return ListApplicationFederatedCredentialsForProviderResponse
     */
    public function listApplicationFederatedCredentialsForProvider($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listApplicationFederatedCredentialsForProviderWithOptions($request, $runtime);
    }

    /**
     * Queries a list of application roles by using a cursor.
     *
     * @param request - ListApplicationRolesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListApplicationRolesResponse
     *
     * @param ListApplicationRolesRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return ListApplicationRolesResponse
     */
    public function listApplicationRolesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->filter) {
            @$query['Filter'] = $request->filter;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListApplicationRoles',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListApplicationRolesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of application roles by using a cursor.
     *
     * @param request - ListApplicationRolesRequest
     *
     * @returns ListApplicationRolesResponse
     *
     * @param ListApplicationRolesRequest $request
     *
     * @return ListApplicationRolesResponse
     */
    public function listApplicationRoles($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listApplicationRolesWithOptions($request, $runtime);
    }

    /**
     * Queries the account synchronization types supported by an application.
     *
     * @param request - ListApplicationSupportedProvisionProtocolTypesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListApplicationSupportedProvisionProtocolTypesResponse
     *
     * @param ListApplicationSupportedProvisionProtocolTypesRequest $request
     * @param RuntimeOptions                                        $runtime
     *
     * @return ListApplicationSupportedProvisionProtocolTypesResponse
     */
    public function listApplicationSupportedProvisionProtocolTypesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListApplicationSupportedProvisionProtocolTypes',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListApplicationSupportedProvisionProtocolTypesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the account synchronization types supported by an application.
     *
     * @param request - ListApplicationSupportedProvisionProtocolTypesRequest
     *
     * @returns ListApplicationSupportedProvisionProtocolTypesResponse
     *
     * @param ListApplicationSupportedProvisionProtocolTypesRequest $request
     *
     * @return ListApplicationSupportedProvisionProtocolTypesResponse
     */
    public function listApplicationSupportedProvisionProtocolTypes($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listApplicationSupportedProvisionProtocolTypesWithOptions($request, $runtime);
    }

    /**
     * Retrieves a list of application tokens.
     *
     * @param request - ListApplicationTokensRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListApplicationTokensResponse
     *
     * @param ListApplicationTokensRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return ListApplicationTokensResponse
     */
    public function listApplicationTokensWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->applicationTokenType) {
            @$query['ApplicationTokenType'] = $request->applicationTokenType;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListApplicationTokens',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListApplicationTokensResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of application tokens.
     *
     * @param request - ListApplicationTokensRequest
     *
     * @returns ListApplicationTokensResponse
     *
     * @param ListApplicationTokensRequest $request
     *
     * @return ListApplicationTokensResponse
     */
    public function listApplicationTokens($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listApplicationTokensWithOptions($request, $runtime);
    }

    /**
     * Queries the information of one or more EIAM applications by paging.
     *
     * @param request - ListApplicationsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListApplicationsResponse
     *
     * @param ListApplicationsRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ListApplicationsResponse
     */
    public function listApplicationsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationCreationType) {
            @$query['ApplicationCreationType'] = $request->applicationCreationType;
        }

        if (null !== $request->applicationIdentityType) {
            @$query['ApplicationIdentityType'] = $request->applicationIdentityType;
        }

        if (null !== $request->applicationIds) {
            @$query['ApplicationIds'] = $request->applicationIds;
        }

        if (null !== $request->applicationName) {
            @$query['ApplicationName'] = $request->applicationName;
        }

        if (null !== $request->applicationTemplateId) {
            @$query['ApplicationTemplateId'] = $request->applicationTemplateId;
        }

        if (null !== $request->authorizationType) {
            @$query['AuthorizationType'] = $request->authorizationType;
        }

        if (null !== $request->customFields) {
            @$query['CustomFields'] = $request->customFields;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->m2MClientStatus) {
            @$query['M2MClientStatus'] = $request->m2MClientStatus;
        }

        if (null !== $request->managedServiceCode) {
            @$query['ManagedServiceCode'] = $request->managedServiceCode;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->resourceServerStatus) {
            @$query['ResourceServerStatus'] = $request->resourceServerStatus;
        }

        if (null !== $request->serviceManaged) {
            @$query['ServiceManaged'] = $request->serviceManaged;
        }

        if (null !== $request->ssoType) {
            @$query['SsoType'] = $request->ssoType;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListApplications',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListApplicationsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the information of one or more EIAM applications by paging.
     *
     * @param request - ListApplicationsRequest
     *
     * @returns ListApplicationsResponse
     *
     * @param ListApplicationsRequest $request
     *
     * @return ListApplicationsResponse
     */
    public function listApplications($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listApplicationsWithOptions($request, $runtime);
    }

    /**
     * Lists the applications associated with an authorization rule.
     *
     * @param request - ListApplicationsForAuthorizationRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListApplicationsForAuthorizationRuleResponse
     *
     * @param ListApplicationsForAuthorizationRuleRequest $request
     * @param RuntimeOptions                              $runtime
     *
     * @return ListApplicationsForAuthorizationRuleResponse
     */
    public function listApplicationsForAuthorizationRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authorizationRuleId) {
            @$query['AuthorizationRuleId'] = $request->authorizationRuleId;
        }

        if (null !== $request->filter) {
            @$query['Filter'] = $request->filter;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListApplicationsForAuthorizationRule',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListApplicationsForAuthorizationRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the applications associated with an authorization rule.
     *
     * @param request - ListApplicationsForAuthorizationRuleRequest
     *
     * @returns ListApplicationsForAuthorizationRuleResponse
     *
     * @param ListApplicationsForAuthorizationRuleRequest $request
     *
     * @return ListApplicationsForAuthorizationRuleResponse
     */
    public function listApplicationsForAuthorizationRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listApplicationsForAuthorizationRuleWithOptions($request, $runtime);
    }

    /**
     * Queries the list of applications that an EIAM group can access.
     *
     * @param request - ListApplicationsForGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListApplicationsForGroupResponse
     *
     * @param ListApplicationsForGroupRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return ListApplicationsForGroupResponse
     */
    public function listApplicationsForGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationIds) {
            @$query['ApplicationIds'] = $request->applicationIds;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListApplicationsForGroup',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListApplicationsForGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of applications that an EIAM group can access.
     *
     * @param request - ListApplicationsForGroupRequest
     *
     * @returns ListApplicationsForGroupResponse
     *
     * @param ListApplicationsForGroupRequest $request
     *
     * @return ListApplicationsForGroupResponse
     */
    public function listApplicationsForGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listApplicationsForGroupWithOptions($request, $runtime);
    }

    /**
     * Retrieves the applications associated with a network access endpoint.
     *
     * @param request - ListApplicationsForNetworkAccessEndpointRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListApplicationsForNetworkAccessEndpointResponse
     *
     * @param ListApplicationsForNetworkAccessEndpointRequest $request
     * @param RuntimeOptions                                  $runtime
     *
     * @return ListApplicationsForNetworkAccessEndpointResponse
     */
    public function listApplicationsForNetworkAccessEndpointWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->networkAccessEndpointId) {
            @$query['NetworkAccessEndpointId'] = $request->networkAccessEndpointId;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListApplicationsForNetworkAccessEndpoint',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListApplicationsForNetworkAccessEndpointResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the applications associated with a network access endpoint.
     *
     * @param request - ListApplicationsForNetworkAccessEndpointRequest
     *
     * @returns ListApplicationsForNetworkAccessEndpointResponse
     *
     * @param ListApplicationsForNetworkAccessEndpointRequest $request
     *
     * @return ListApplicationsForNetworkAccessEndpointResponse
     */
    public function listApplicationsForNetworkAccessEndpoint($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listApplicationsForNetworkAccessEndpointWithOptions($request, $runtime);
    }

    /**
     * Queries the applications associated with a network zone.
     *
     * @param request - ListApplicationsForNetworkZoneRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListApplicationsForNetworkZoneResponse
     *
     * @param ListApplicationsForNetworkZoneRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return ListApplicationsForNetworkZoneResponse
     */
    public function listApplicationsForNetworkZoneWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->networkZoneId) {
            @$query['NetworkZoneId'] = $request->networkZoneId;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->previousToken) {
            @$query['PreviousToken'] = $request->previousToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListApplicationsForNetworkZone',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListApplicationsForNetworkZoneResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the applications associated with a network zone.
     *
     * @param request - ListApplicationsForNetworkZoneRequest
     *
     * @returns ListApplicationsForNetworkZoneResponse
     *
     * @param ListApplicationsForNetworkZoneRequest $request
     *
     * @return ListApplicationsForNetworkZoneResponse
     */
    public function listApplicationsForNetworkZone($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listApplicationsForNetworkZoneWithOptions($request, $runtime);
    }

    /**
     * Invokes the ListApplicationsForOrganizationalUnit operation to query a list of applications accessible to an EIAM organizational unit by using paging. The returned result includes application IDs. To obtain detailed application information, invoke the GetApplication operation.
     *
     * @remarks
     * This operation queries only the direct permissions of the organizational unit, which are the applications directly assigned to the organizational unit. When you call this operation, you can filter applications by using the **ApplicationIds** parameter.
     *
     * @param request - ListApplicationsForOrganizationalUnitRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListApplicationsForOrganizationalUnitResponse
     *
     * @param ListApplicationsForOrganizationalUnitRequest $request
     * @param RuntimeOptions                               $runtime
     *
     * @return ListApplicationsForOrganizationalUnitResponse
     */
    public function listApplicationsForOrganizationalUnitWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationIds) {
            @$query['ApplicationIds'] = $request->applicationIds;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->organizationalUnitId) {
            @$query['OrganizationalUnitId'] = $request->organizationalUnitId;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListApplicationsForOrganizationalUnit',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListApplicationsForOrganizationalUnitResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Invokes the ListApplicationsForOrganizationalUnit operation to query a list of applications accessible to an EIAM organizational unit by using paging. The returned result includes application IDs. To obtain detailed application information, invoke the GetApplication operation.
     *
     * @remarks
     * This operation queries only the direct permissions of the organizational unit, which are the applications directly assigned to the organizational unit. When you call this operation, you can filter applications by using the **ApplicationIds** parameter.
     *
     * @param request - ListApplicationsForOrganizationalUnitRequest
     *
     * @returns ListApplicationsForOrganizationalUnitResponse
     *
     * @param ListApplicationsForOrganizationalUnitRequest $request
     *
     * @return ListApplicationsForOrganizationalUnitResponse
     */
    public function listApplicationsForOrganizationalUnit($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listApplicationsForOrganizationalUnitWithOptions($request, $runtime);
    }

    /**
     * Calls the ListApplicationsForUser operation to perform a paging query on the list of applications accessible to an EIAM account. The response includes application IDs. To obtain detailed application information, call the GetApplication operation.
     *
     * @param request - ListApplicationsForUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListApplicationsForUserResponse
     *
     * @param ListApplicationsForUserRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return ListApplicationsForUserResponse
     */
    public function listApplicationsForUserWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationIds) {
            @$query['ApplicationIds'] = $request->applicationIds;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->queryMode) {
            @$query['QueryMode'] = $request->queryMode;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListApplicationsForUser',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListApplicationsForUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the ListApplicationsForUser operation to perform a paging query on the list of applications accessible to an EIAM account. The response includes application IDs. To obtain detailed application information, call the GetApplication operation.
     *
     * @param request - ListApplicationsForUserRequest
     *
     * @returns ListApplicationsForUserResponse
     *
     * @param ListApplicationsForUserRequest $request
     *
     * @return ListApplicationsForUserResponse
     */
    public function listApplicationsForUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listApplicationsForUserWithOptions($request, $runtime);
    }

    /**
     * Lists the authorization resources.
     *
     * @remarks
     * This operation queries only the direct permissions of an organization, which are applications directly assigned to the organization. When you call this operation, you can use the **ApplicationIds** parameter to filter applications.
     *
     * @param request - ListAuthorizationResourcesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAuthorizationResourcesResponse
     *
     * @param ListAuthorizationResourcesRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return ListAuthorizationResourcesResponse
     */
    public function listAuthorizationResourcesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authorizationRuleId) {
            @$query['AuthorizationRuleId'] = $request->authorizationRuleId;
        }

        if (null !== $request->filter) {
            @$query['Filter'] = $request->filter;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAuthorizationResources',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAuthorizationResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the authorization resources.
     *
     * @remarks
     * This operation queries only the direct permissions of an organization, which are applications directly assigned to the organization. When you call this operation, you can use the **ApplicationIds** parameter to filter applications.
     *
     * @param request - ListAuthorizationResourcesRequest
     *
     * @returns ListAuthorizationResourcesResponse
     *
     * @param ListAuthorizationResourcesRequest $request
     *
     * @return ListAuthorizationResourcesResponse
     */
    public function listAuthorizationResources($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAuthorizationResourcesWithOptions($request, $runtime);
    }

    /**
     * Lists authorization rules.
     *
     * @param request - ListAuthorizationRulesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAuthorizationRulesResponse
     *
     * @param ListAuthorizationRulesRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ListAuthorizationRulesResponse
     */
    public function listAuthorizationRulesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->filter) {
            @$query['Filter'] = $request->filter;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAuthorizationRules',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAuthorizationRulesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists authorization rules.
     *
     * @param request - ListAuthorizationRulesRequest
     *
     * @returns ListAuthorizationRulesResponse
     *
     * @param ListAuthorizationRulesRequest $request
     *
     * @return ListAuthorizationRulesResponse
     */
    public function listAuthorizationRules($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAuthorizationRulesWithOptions($request, $runtime);
    }

    /**
     * Lists the authorization rules associated with an application.
     *
     * @param request - ListAuthorizationRulesForApplicationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAuthorizationRulesForApplicationResponse
     *
     * @param ListAuthorizationRulesForApplicationRequest $request
     * @param RuntimeOptions                              $runtime
     *
     * @return ListAuthorizationRulesForApplicationResponse
     */
    public function listAuthorizationRulesForApplicationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAuthorizationRulesForApplication',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAuthorizationRulesForApplicationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the authorization rules associated with an application.
     *
     * @param request - ListAuthorizationRulesForApplicationRequest
     *
     * @returns ListAuthorizationRulesForApplicationResponse
     *
     * @param ListAuthorizationRulesForApplicationRequest $request
     *
     * @return ListAuthorizationRulesForApplicationResponse
     */
    public function listAuthorizationRulesForApplication($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAuthorizationRulesForApplicationWithOptions($request, $runtime);
    }

    /**
     * Lists the authorization rules associated with a group.
     *
     * @param request - ListAuthorizationRulesForGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAuthorizationRulesForGroupResponse
     *
     * @param ListAuthorizationRulesForGroupRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return ListAuthorizationRulesForGroupResponse
     */
    public function listAuthorizationRulesForGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAuthorizationRulesForGroup',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAuthorizationRulesForGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the authorization rules associated with a group.
     *
     * @param request - ListAuthorizationRulesForGroupRequest
     *
     * @returns ListAuthorizationRulesForGroupResponse
     *
     * @param ListAuthorizationRulesForGroupRequest $request
     *
     * @return ListAuthorizationRulesForGroupResponse
     */
    public function listAuthorizationRulesForGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAuthorizationRulesForGroupWithOptions($request, $runtime);
    }

    /**
     * Lists the authorization rules associated with an account.
     *
     * @param request - ListAuthorizationRulesForUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAuthorizationRulesForUserResponse
     *
     * @param ListAuthorizationRulesForUserRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return ListAuthorizationRulesForUserResponse
     */
    public function listAuthorizationRulesForUserWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAuthorizationRulesForUser',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAuthorizationRulesForUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the authorization rules associated with an account.
     *
     * @param request - ListAuthorizationRulesForUserRequest
     *
     * @returns ListAuthorizationRulesForUserResponse
     *
     * @param ListAuthorizationRulesForUserRequest $request
     *
     * @return ListAuthorizationRulesForUserResponse
     */
    public function listAuthorizationRulesForUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAuthorizationRulesForUserWithOptions($request, $runtime);
    }

    /**
     * Retrieves a list of all authorization servers for an instance.
     *
     * @param request - ListAuthorizationServersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAuthorizationServersResponse
     *
     * @param ListAuthorizationServersRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return ListAuthorizationServersResponse
     */
    public function listAuthorizationServersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAuthorizationServers',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAuthorizationServersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of all authorization servers for an instance.
     *
     * @param request - ListAuthorizationServersRequest
     *
     * @returns ListAuthorizationServersResponse
     *
     * @param ListAuthorizationServersRequest $request
     *
     * @return ListAuthorizationServersResponse
     */
    public function listAuthorizationServers($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAuthorizationServersWithOptions($request, $runtime);
    }

    /**
     * Retrieves a list of brands.
     *
     * @param request - ListBrandsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListBrandsResponse
     *
     * @param ListBrandsRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return ListBrandsResponse
     */
    public function listBrandsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->previousToken) {
            @$query['PreviousToken'] = $request->previousToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListBrands',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListBrandsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of brands.
     *
     * @param request - ListBrandsRequest
     *
     * @returns ListBrandsResponse
     *
     * @param ListBrandsRequest $request
     *
     * @return ListBrandsResponse
     */
    public function listBrands($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listBrandsWithOptions($request, $runtime);
    }

    /**
     * Queries the ClientPublicKeys of a specified application by using a cursor.
     *
     * @param request - ListClientPublicKeysRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListClientPublicKeysResponse
     *
     * @param ListClientPublicKeysRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return ListClientPublicKeysResponse
     */
    public function listClientPublicKeysWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListClientPublicKeys',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListClientPublicKeysResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the ClientPublicKeys of a specified application by using a cursor.
     *
     * @param request - ListClientPublicKeysRequest
     *
     * @returns ListClientPublicKeysResponse
     *
     * @param ListClientPublicKeysRequest $request
     *
     * @return ListClientPublicKeysResponse
     */
    public function listClientPublicKeys($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listClientPublicKeysWithOptions($request, $runtime);
    }

    /**
     * Queries the cloud account resource list with paging.
     *
     * @param request - ListCloudAccountResourcesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListCloudAccountResourcesResponse
     *
     * @param ListCloudAccountResourcesRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return ListCloudAccountResourcesResponse
     */
    public function listCloudAccountResourcesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cloudAccountId) {
            @$query['CloudAccountId'] = $request->cloudAccountId;
        }

        if (null !== $request->cloudAccountResourceEntityType) {
            @$query['CloudAccountResourceEntityType'] = $request->cloudAccountResourceEntityType;
        }

        if (null !== $request->cloudAccountResourceIds) {
            @$query['CloudAccountResourceIds'] = $request->cloudAccountResourceIds;
        }

        if (null !== $request->cloudAccountResourceNameContains) {
            @$query['CloudAccountResourceNameContains'] = $request->cloudAccountResourceNameContains;
        }

        if (null !== $request->cloudAccountResourceNamePrefix) {
            @$query['CloudAccountResourceNamePrefix'] = $request->cloudAccountResourceNamePrefix;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListCloudAccountResources',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListCloudAccountResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the cloud account resource list with paging.
     *
     * @param request - ListCloudAccountResourcesRequest
     *
     * @returns ListCloudAccountResourcesResponse
     *
     * @param ListCloudAccountResourcesRequest $request
     *
     * @return ListCloudAccountResourcesResponse
     */
    public function listCloudAccountResources($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listCloudAccountResourcesWithOptions($request, $runtime);
    }

    /**
     * Queries the list of cloud account resources associated with a specified cloud permission template by using a paging query.
     *
     * @param request - ListCloudAccountResourcesForCloudPermissionTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListCloudAccountResourcesForCloudPermissionTemplateResponse
     *
     * @param ListCloudAccountResourcesForCloudPermissionTemplateRequest $request
     * @param RuntimeOptions                                             $runtime
     *
     * @return ListCloudAccountResourcesForCloudPermissionTemplateResponse
     */
    public function listCloudAccountResourcesForCloudPermissionTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cloudAccountId) {
            @$query['CloudAccountId'] = $request->cloudAccountId;
        }

        if (null !== $request->cloudAccountResourceEntityType) {
            @$query['CloudAccountResourceEntityType'] = $request->cloudAccountResourceEntityType;
        }

        if (null !== $request->cloudPermissionTemplateId) {
            @$query['CloudPermissionTemplateId'] = $request->cloudPermissionTemplateId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListCloudAccountResourcesForCloudPermissionTemplate',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListCloudAccountResourcesForCloudPermissionTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of cloud account resources associated with a specified cloud permission template by using a paging query.
     *
     * @param request - ListCloudAccountResourcesForCloudPermissionTemplateRequest
     *
     * @returns ListCloudAccountResourcesForCloudPermissionTemplateResponse
     *
     * @param ListCloudAccountResourcesForCloudPermissionTemplateRequest $request
     *
     * @return ListCloudAccountResourcesForCloudPermissionTemplateResponse
     */
    public function listCloudAccountResourcesForCloudPermissionTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listCloudAccountResourcesForCloudPermissionTemplateWithOptions($request, $runtime);
    }

    /**
     * Queries the information of one or more cloud account roles by using paging.
     *
     * @param request - ListCloudAccountRolesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListCloudAccountRolesResponse
     *
     * @param ListCloudAccountRolesRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return ListCloudAccountRolesResponse
     */
    public function listCloudAccountRolesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cloudAccountId) {
            @$query['CloudAccountId'] = $request->cloudAccountId;
        }

        if (null !== $request->cloudAccountRoleHealth) {
            @$query['CloudAccountRoleHealth'] = $request->cloudAccountRoleHealth;
        }

        if (null !== $request->cloudAccountRoleNameStartsWith) {
            @$query['CloudAccountRoleNameStartsWith'] = $request->cloudAccountRoleNameStartsWith;
        }

        if (null !== $request->filter) {
            @$query['Filter'] = $request->filter;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListCloudAccountRoles',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListCloudAccountRolesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the information of one or more cloud account roles by using paging.
     *
     * @param request - ListCloudAccountRolesRequest
     *
     * @returns ListCloudAccountRolesResponse
     *
     * @param ListCloudAccountRolesRequest $request
     *
     * @return ListCloudAccountRolesResponse
     */
    public function listCloudAccountRoles($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listCloudAccountRolesWithOptions($request, $runtime);
    }

    /**
     * Queries the information of one or more cloud accounts by using paging.
     *
     * @param request - ListCloudAccountsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListCloudAccountsResponse
     *
     * @param ListCloudAccountsRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return ListCloudAccountsResponse
     */
    public function listCloudAccountsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cloudAccountHealth) {
            @$query['CloudAccountHealth'] = $request->cloudAccountHealth;
        }

        if (null !== $request->cloudAccountNameStartsWith) {
            @$query['CloudAccountNameStartsWith'] = $request->cloudAccountNameStartsWith;
        }

        if (null !== $request->filter) {
            @$query['Filter'] = $request->filter;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->privilegeStatus) {
            @$query['PrivilegeStatus'] = $request->privilegeStatus;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListCloudAccounts',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListCloudAccountsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the information of one or more cloud accounts by using paging.
     *
     * @param request - ListCloudAccountsRequest
     *
     * @returns ListCloudAccountsResponse
     *
     * @param ListCloudAccountsRequest $request
     *
     * @return ListCloudAccountsResponse
     */
    public function listCloudAccounts($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listCloudAccountsWithOptions($request, $runtime);
    }

    /**
     * Queries the information of one or more permission templates by paging.
     *
     * @param request - ListCloudPermissionTemplatesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListCloudPermissionTemplatesResponse
     *
     * @param ListCloudPermissionTemplatesRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return ListCloudPermissionTemplatesResponse
     */
    public function listCloudPermissionTemplatesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->approvalExemptStatus) {
            @$query['ApprovalExemptStatus'] = $request->approvalExemptStatus;
        }

        if (null !== $request->cloudAccountId) {
            @$query['CloudAccountId'] = $request->cloudAccountId;
        }

        if (null !== $request->cloudPermissionTemplateNamePrefix) {
            @$query['CloudPermissionTemplateNamePrefix'] = $request->cloudPermissionTemplateNamePrefix;
        }

        if (null !== $request->cloudPermissionTemplateSharingMode) {
            @$query['CloudPermissionTemplateSharingMode'] = $request->cloudPermissionTemplateSharingMode;
        }

        if (null !== $request->cloudPermissionTemplateUsageType) {
            @$query['CloudPermissionTemplateUsageType'] = $request->cloudPermissionTemplateUsageType;
        }

        if (null !== $request->creatorType) {
            @$query['CreatorType'] = $request->creatorType;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListCloudPermissionTemplates',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListCloudPermissionTemplatesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the information of one or more permission templates by paging.
     *
     * @param request - ListCloudPermissionTemplatesRequest
     *
     * @returns ListCloudPermissionTemplatesResponse
     *
     * @param ListCloudPermissionTemplatesRequest $request
     *
     * @return ListCloudPermissionTemplatesResponse
     */
    public function listCloudPermissionTemplates($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listCloudPermissionTemplatesWithOptions($request, $runtime);
    }

    /**
     * Lists conditional access policies.
     *
     * @remarks
     * Queries conditional access policies by page.
     *
     * @param request - ListConditionalAccessPoliciesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListConditionalAccessPoliciesResponse
     *
     * @param ListConditionalAccessPoliciesRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return ListConditionalAccessPoliciesResponse
     */
    public function listConditionalAccessPoliciesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->previousToken) {
            @$query['PreviousToken'] = $request->previousToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListConditionalAccessPolicies',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListConditionalAccessPoliciesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists conditional access policies.
     *
     * @remarks
     * Queries conditional access policies by page.
     *
     * @param request - ListConditionalAccessPoliciesRequest
     *
     * @returns ListConditionalAccessPoliciesResponse
     *
     * @param ListConditionalAccessPoliciesRequest $request
     *
     * @return ListConditionalAccessPoliciesResponse
     */
    public function listConditionalAccessPolicies($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listConditionalAccessPoliciesWithOptions($request, $runtime);
    }

    /**
     * Retrieves the conditional access policies associated with an application.
     *
     * @param request - ListConditionalAccessPoliciesForApplicationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListConditionalAccessPoliciesForApplicationResponse
     *
     * @param ListConditionalAccessPoliciesForApplicationRequest $request
     * @param RuntimeOptions                                     $runtime
     *
     * @return ListConditionalAccessPoliciesForApplicationResponse
     */
    public function listConditionalAccessPoliciesForApplicationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListConditionalAccessPoliciesForApplication',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListConditionalAccessPoliciesForApplicationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the conditional access policies associated with an application.
     *
     * @param request - ListConditionalAccessPoliciesForApplicationRequest
     *
     * @returns ListConditionalAccessPoliciesForApplicationResponse
     *
     * @param ListConditionalAccessPoliciesForApplicationRequest $request
     *
     * @return ListConditionalAccessPoliciesForApplicationResponse
     */
    public function listConditionalAccessPoliciesForApplication($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listConditionalAccessPoliciesForApplicationWithOptions($request, $runtime);
    }

    /**
     * Retrieves the list of conditional access policies associated with a network zone.
     *
     * @remarks
     * Retrieves the list of conditional access policies associated with a network zone.
     *
     * @param request - ListConditionalAccessPoliciesForNetworkZoneRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListConditionalAccessPoliciesForNetworkZoneResponse
     *
     * @param ListConditionalAccessPoliciesForNetworkZoneRequest $request
     * @param RuntimeOptions                                     $runtime
     *
     * @return ListConditionalAccessPoliciesForNetworkZoneResponse
     */
    public function listConditionalAccessPoliciesForNetworkZoneWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->networkZoneId) {
            @$query['NetworkZoneId'] = $request->networkZoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListConditionalAccessPoliciesForNetworkZone',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListConditionalAccessPoliciesForNetworkZoneResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of conditional access policies associated with a network zone.
     *
     * @remarks
     * Retrieves the list of conditional access policies associated with a network zone.
     *
     * @param request - ListConditionalAccessPoliciesForNetworkZoneRequest
     *
     * @returns ListConditionalAccessPoliciesForNetworkZoneResponse
     *
     * @param ListConditionalAccessPoliciesForNetworkZoneRequest $request
     *
     * @return ListConditionalAccessPoliciesForNetworkZoneResponse
     */
    public function listConditionalAccessPoliciesForNetworkZone($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listConditionalAccessPoliciesForNetworkZoneWithOptions($request, $runtime);
    }

    /**
     * Retrieves the conditional access policies associated with a user.
     *
     * @param request - ListConditionalAccessPoliciesForUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListConditionalAccessPoliciesForUserResponse
     *
     * @param ListConditionalAccessPoliciesForUserRequest $request
     * @param RuntimeOptions                              $runtime
     *
     * @return ListConditionalAccessPoliciesForUserResponse
     */
    public function listConditionalAccessPoliciesForUserWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListConditionalAccessPoliciesForUser',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListConditionalAccessPoliciesForUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the conditional access policies associated with a user.
     *
     * @param request - ListConditionalAccessPoliciesForUserRequest
     *
     * @returns ListConditionalAccessPoliciesForUserResponse
     *
     * @param ListConditionalAccessPoliciesForUserRequest $request
     *
     * @return ListConditionalAccessPoliciesForUserResponse
     */
    public function listConditionalAccessPoliciesForUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listConditionalAccessPoliciesForUserWithOptions($request, $runtime);
    }

    /**
     * Lists credential providers.
     *
     * @param request - ListCredentialProvidersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListCredentialProvidersResponse
     *
     * @param ListCredentialProvidersRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return ListCredentialProvidersResponse
     */
    public function listCredentialProvidersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->credentialProviderIds) {
            @$query['CredentialProviderIds'] = $request->credentialProviderIds;
        }

        if (null !== $request->credentialProviderTypes) {
            @$query['CredentialProviderTypes'] = $request->credentialProviderTypes;
        }

        if (null !== $request->filter) {
            @$query['Filter'] = $request->filter;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->statuses) {
            @$query['Statuses'] = $request->statuses;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListCredentialProviders',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListCredentialProvidersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists credential providers.
     *
     * @param request - ListCredentialProvidersRequest
     *
     * @returns ListCredentialProvidersResponse
     *
     * @param ListCredentialProvidersRequest $request
     *
     * @return ListCredentialProvidersResponse
     */
    public function listCredentialProviders($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listCredentialProvidersWithOptions($request, $runtime);
    }

    /**
     * Queries the information of one or more credentials by using paging.
     *
     * @param request - ListCredentialsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListCredentialsResponse
     *
     * @param ListCredentialsRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return ListCredentialsResponse
     */
    public function listCredentialsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->credentialExternalIds) {
            @$query['CredentialExternalIds'] = $request->credentialExternalIds;
        }

        if (null !== $request->credentialIds) {
            @$query['CredentialIds'] = $request->credentialIds;
        }

        if (null !== $request->credentialSharingScopes) {
            @$query['CredentialSharingScopes'] = $request->credentialSharingScopes;
        }

        if (null !== $request->credentialTypes) {
            @$query['CredentialTypes'] = $request->credentialTypes;
        }

        if (null !== $request->filter) {
            @$query['Filter'] = $request->filter;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->statuses) {
            @$query['Statuses'] = $request->statuses;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListCredentials',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListCredentialsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the information of one or more credentials by using paging.
     *
     * @param request - ListCredentialsRequest
     *
     * @returns ListCredentialsResponse
     *
     * @param ListCredentialsRequest $request
     *
     * @return ListCredentialsResponse
     */
    public function listCredentials($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listCredentialsWithOptions($request, $runtime);
    }

    /**
     * Queries custom privacy policies.
     *
     * @param request - ListCustomPrivacyPoliciesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListCustomPrivacyPoliciesResponse
     *
     * @param ListCustomPrivacyPoliciesRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return ListCustomPrivacyPoliciesResponse
     */
    public function listCustomPrivacyPoliciesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->customPrivacyPolicyNameStartsWith) {
            @$query['CustomPrivacyPolicyNameStartsWith'] = $request->customPrivacyPolicyNameStartsWith;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->previousToken) {
            @$query['PreviousToken'] = $request->previousToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListCustomPrivacyPolicies',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListCustomPrivacyPoliciesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries custom privacy policies.
     *
     * @param request - ListCustomPrivacyPoliciesRequest
     *
     * @returns ListCustomPrivacyPoliciesResponse
     *
     * @param ListCustomPrivacyPoliciesRequest $request
     *
     * @return ListCustomPrivacyPoliciesResponse
     */
    public function listCustomPrivacyPolicies($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listCustomPrivacyPoliciesWithOptions($request, $runtime);
    }

    /**
     * Retrieves the resources associated with a brand.
     *
     * @param request - ListCustomPrivacyPoliciesForBrandRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListCustomPrivacyPoliciesForBrandResponse
     *
     * @param ListCustomPrivacyPoliciesForBrandRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return ListCustomPrivacyPoliciesForBrandResponse
     */
    public function listCustomPrivacyPoliciesForBrandWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->brandId) {
            @$query['BrandId'] = $request->brandId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->previousToken) {
            @$query['PreviousToken'] = $request->previousToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListCustomPrivacyPoliciesForBrand',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListCustomPrivacyPoliciesForBrandResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the resources associated with a brand.
     *
     * @param request - ListCustomPrivacyPoliciesForBrandRequest
     *
     * @returns ListCustomPrivacyPoliciesForBrandResponse
     *
     * @param ListCustomPrivacyPoliciesForBrandRequest $request
     *
     * @return ListCustomPrivacyPoliciesForBrandResponse
     */
    public function listCustomPrivacyPoliciesForBrand($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listCustomPrivacyPoliciesForBrandWithOptions($request, $runtime);
    }

    /**
     * Lists the proxy tokens for the domain name of an EIAM instance.
     *
     * @param request - ListDomainProxyTokensRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDomainProxyTokensResponse
     *
     * @param ListDomainProxyTokensRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return ListDomainProxyTokensResponse
     */
    public function listDomainProxyTokensWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->domainId) {
            @$query['DomainId'] = $request->domainId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDomainProxyTokens',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDomainProxyTokensResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the proxy tokens for the domain name of an EIAM instance.
     *
     * @param request - ListDomainProxyTokensRequest
     *
     * @returns ListDomainProxyTokensResponse
     *
     * @param ListDomainProxyTokensRequest $request
     *
     * @return ListDomainProxyTokensResponse
     */
    public function listDomainProxyTokens($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDomainProxyTokensWithOptions($request, $runtime);
    }

    /**
     * Queries the domain names of an EIAM instance, including the default domain name and custom domain names.
     *
     * @param request - ListDomainsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDomainsResponse
     *
     * @param ListDomainsRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return ListDomainsResponse
     */
    public function listDomainsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->brandId) {
            @$query['BrandId'] = $request->brandId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDomains',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDomainsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the domain names of an EIAM instance, including the default domain name and custom domain names.
     *
     * @param request - ListDomainsRequest
     *
     * @returns ListDomainsResponse
     *
     * @param ListDomainsRequest $request
     *
     * @return ListDomainsResponse
     */
    public function listDomains($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDomainsWithOptions($request, $runtime);
    }

    /**
     * Queries the list of EIAM 2.0 and EIAM 1.0 instances.
     *
     * @param request - ListEiamInstancesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListEiamInstancesResponse
     *
     * @param ListEiamInstancesRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return ListEiamInstancesResponse
     */
    public function listEiamInstancesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceIds) {
            @$query['InstanceIds'] = $request->instanceIds;
        }

        if (null !== $request->instanceRegionId) {
            @$query['InstanceRegionId'] = $request->instanceRegionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListEiamInstances',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListEiamInstancesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of EIAM 2.0 and EIAM 1.0 instances.
     *
     * @param request - ListEiamInstancesRequest
     *
     * @returns ListEiamInstancesResponse
     *
     * @param ListEiamInstancesRequest $request
     *
     * @return ListEiamInstancesResponse
     */
    public function listEiamInstances($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listEiamInstancesWithOptions($request, $runtime);
    }

    /**
     * Lists the regions available for EIAM 1.0 and EIAM 2.0.
     *
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListEiamRegionsResponse
     *
     * @param RuntimeOptions $runtime
     *
     * @return ListEiamRegionsResponse
     */
    public function listEiamRegionsWithOptions($runtime)
    {
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'ListEiamRegions',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListEiamRegionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the regions available for EIAM 1.0 and EIAM 2.0.
     *
     * @returns ListEiamRegionsResponse
     *
     * @return ListEiamRegionsResponse
     */
    public function listEiamRegions()
    {
        $runtime = new RuntimeOptions([]);

        return $this->listEiamRegionsWithOptions($runtime);
    }

    /**
     * Queries the event list.
     *
     * @param request - ListEventTypesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListEventTypesResponse
     *
     * @param ListEventTypesRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return ListEventTypesResponse
     */
    public function listEventTypesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListEventTypes',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListEventTypesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the event list.
     *
     * @param request - ListEventTypesRequest
     *
     * @returns ListEventTypesResponse
     *
     * @param ListEventTypesRequest $request
     *
     * @return ListEventTypesResponse
     */
    public function listEventTypes($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listEventTypesWithOptions($request, $runtime);
    }

    /**
     * Queries federated trust sources.
     *
     * @param request - ListFederatedCredentialProvidersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListFederatedCredentialProvidersResponse
     *
     * @param ListFederatedCredentialProvidersRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return ListFederatedCredentialProvidersResponse
     */
    public function listFederatedCredentialProvidersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->federatedCredentialProviderName) {
            @$query['FederatedCredentialProviderName'] = $request->federatedCredentialProviderName;
        }

        if (null !== $request->federatedCredentialProviderType) {
            @$query['FederatedCredentialProviderType'] = $request->federatedCredentialProviderType;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->previousToken) {
            @$query['PreviousToken'] = $request->previousToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListFederatedCredentialProviders',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListFederatedCredentialProvidersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries federated trust sources.
     *
     * @param request - ListFederatedCredentialProvidersRequest
     *
     * @returns ListFederatedCredentialProvidersResponse
     *
     * @param ListFederatedCredentialProvidersRequest $request
     *
     * @return ListFederatedCredentialProvidersResponse
     */
    public function listFederatedCredentialProviders($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listFederatedCredentialProvidersWithOptions($request, $runtime);
    }

    /**
     * List EIAM account groups.
     *
     * @param request - ListGroupsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListGroupsResponse
     *
     * @param ListGroupsRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return ListGroupsResponse
     */
    public function listGroupsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupExternalId) {
            @$query['GroupExternalId'] = $request->groupExternalId;
        }

        if (null !== $request->groupIds) {
            @$query['GroupIds'] = $request->groupIds;
        }

        if (null !== $request->groupName) {
            @$query['GroupName'] = $request->groupName;
        }

        if (null !== $request->groupNameStartsWith) {
            @$query['GroupNameStartsWith'] = $request->groupNameStartsWith;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListGroups',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListGroupsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * List EIAM account groups.
     *
     * @param request - ListGroupsRequest
     *
     * @returns ListGroupsResponse
     *
     * @param ListGroupsRequest $request
     *
     * @return ListGroupsResponse
     */
    public function listGroups($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listGroupsWithOptions($request, $runtime);
    }

    /**
     * Performs a paging query on the list of groups that are authorized to access an application. The response includes group IDs. To obtain detailed group information, call the GetGroup operation.
     *
     * @param request - ListGroupsForApplicationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListGroupsForApplicationResponse
     *
     * @param ListGroupsForApplicationRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return ListGroupsForApplicationResponse
     */
    public function listGroupsForApplicationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->applicationRoleId) {
            @$query['ApplicationRoleId'] = $request->applicationRoleId;
        }

        if (null !== $request->groupIds) {
            @$query['GroupIds'] = $request->groupIds;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListGroupsForApplication',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListGroupsForApplicationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paging query on the list of groups that are authorized to access an application. The response includes group IDs. To obtain detailed group information, call the GetGroup operation.
     *
     * @param request - ListGroupsForApplicationRequest
     *
     * @returns ListGroupsForApplicationResponse
     *
     * @param ListGroupsForApplicationRequest $request
     *
     * @return ListGroupsForApplicationResponse
     */
    public function listGroupsForApplication($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listGroupsForApplicationWithOptions($request, $runtime);
    }

    /**
     * Lists the groups associated with an authorization rule.
     *
     * @param request - ListGroupsForAuthorizationRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListGroupsForAuthorizationRuleResponse
     *
     * @param ListGroupsForAuthorizationRuleRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return ListGroupsForAuthorizationRuleResponse
     */
    public function listGroupsForAuthorizationRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authorizationRuleId) {
            @$query['AuthorizationRuleId'] = $request->authorizationRuleId;
        }

        if (null !== $request->filter) {
            @$query['Filter'] = $request->filter;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListGroupsForAuthorizationRule',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListGroupsForAuthorizationRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the groups associated with an authorization rule.
     *
     * @param request - ListGroupsForAuthorizationRuleRequest
     *
     * @returns ListGroupsForAuthorizationRuleResponse
     *
     * @param ListGroupsForAuthorizationRuleRequest $request
     *
     * @return ListGroupsForAuthorizationRuleResponse
     */
    public function listGroupsForAuthorizationRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listGroupsForAuthorizationRuleWithOptions($request, $runtime);
    }

    /**
     * Queries the scopes authorized to groups for the current resource server by using a cursor.
     *
     * @param request - ListGroupsForResourceServerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListGroupsForResourceServerResponse
     *
     * @param ListGroupsForResourceServerRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return ListGroupsForResourceServerResponse
     */
    public function listGroupsForResourceServerWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->filter) {
            @$query['Filter'] = $request->filter;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->resourceServerScopeId) {
            @$query['ResourceServerScopeId'] = $request->resourceServerScopeId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListGroupsForResourceServer',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListGroupsForResourceServerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the scopes authorized to groups for the current resource server by using a cursor.
     *
     * @param request - ListGroupsForResourceServerRequest
     *
     * @returns ListGroupsForResourceServerResponse
     *
     * @param ListGroupsForResourceServerRequest $request
     *
     * @return ListGroupsForResourceServerResponse
     */
    public function listGroupsForResourceServer($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listGroupsForResourceServerWithOptions($request, $runtime);
    }

    /**
     * Queries the groups to which a specified EIAM account belongs.
     *
     * @param request - ListGroupsForUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListGroupsForUserResponse
     *
     * @param ListGroupsForUserRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return ListGroupsForUserResponse
     */
    public function listGroupsForUserWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListGroupsForUser',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListGroupsForUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the groups to which a specified EIAM account belongs.
     *
     * @param request - ListGroupsForUserRequest
     *
     * @returns ListGroupsForUserResponse
     *
     * @param ListGroupsForUserRequest $request
     *
     * @return ListGroupsForUserResponse
     */
    public function listGroupsForUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listGroupsForUserWithOptions($request, $runtime);
    }

    /**
     * Queries a list of identity providers.
     *
     * @param request - ListIdentityProvidersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListIdentityProvidersResponse
     *
     * @param ListIdentityProvidersRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return ListIdentityProvidersResponse
     */
    public function listIdentityProvidersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->direction) {
            @$query['Direction'] = $request->direction;
        }

        if (null !== $request->identityProviderType) {
            @$query['IdentityProviderType'] = $request->identityProviderType;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListIdentityProviders',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListIdentityProvidersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of identity providers.
     *
     * @param request - ListIdentityProvidersRequest
     *
     * @returns ListIdentityProvidersResponse
     *
     * @param ListIdentityProvidersRequest $request
     *
     * @return ListIdentityProvidersResponse
     */
    public function listIdentityProviders($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listIdentityProvidersWithOptions($request, $runtime);
    }

    /**
     * Retrieves the identity provider (IdP) information for a network access endpoint.
     *
     * @param request - ListIdentityProvidersForNetworkAccessEndpointRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListIdentityProvidersForNetworkAccessEndpointResponse
     *
     * @param ListIdentityProvidersForNetworkAccessEndpointRequest $request
     * @param RuntimeOptions                                       $runtime
     *
     * @return ListIdentityProvidersForNetworkAccessEndpointResponse
     */
    public function listIdentityProvidersForNetworkAccessEndpointWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->networkAccessEndpointId) {
            @$query['NetworkAccessEndpointId'] = $request->networkAccessEndpointId;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListIdentityProvidersForNetworkAccessEndpoint',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListIdentityProvidersForNetworkAccessEndpointResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the identity provider (IdP) information for a network access endpoint.
     *
     * @param request - ListIdentityProvidersForNetworkAccessEndpointRequest
     *
     * @returns ListIdentityProvidersForNetworkAccessEndpointResponse
     *
     * @param ListIdentityProvidersForNetworkAccessEndpointRequest $request
     *
     * @return ListIdentityProvidersForNetworkAccessEndpointResponse
     */
    public function listIdentityProvidersForNetworkAccessEndpoint($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listIdentityProvidersForNetworkAccessEndpointWithOptions($request, $runtime);
    }

    /**
     * Queries information about one or more EIAM instances.
     *
     * @param request - ListInstancesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListInstancesResponse
     *
     * @param ListInstancesRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return ListInstancesResponse
     */
    public function listInstancesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->crossRegionReplication) {
            @$query['CrossRegionReplication'] = $request->crossRegionReplication;
        }

        if (null !== $request->edition) {
            @$query['Edition'] = $request->edition;
        }

        if (null !== $request->instanceIds) {
            @$query['InstanceIds'] = $request->instanceIds;
        }

        if (null !== $request->managedServiceCode) {
            @$query['ManagedServiceCode'] = $request->managedServiceCode;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->serviceManaged) {
            @$query['ServiceManaged'] = $request->serviceManaged;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListInstances',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListInstancesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries information about one or more EIAM instances.
     *
     * @param request - ListInstancesRequest
     *
     * @returns ListInstancesResponse
     *
     * @param ListInstancesRequest $request
     *
     * @return ListInstancesResponse
     */
    public function listInstances($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listInstancesWithOptions($request, $runtime);
    }

    /**
     * Queries resource synchronization tasks.
     *
     * @remarks
     * You can use one of the following two methods to view the returned data:
     * - Method 1: When querying the first page during paging in a paged query, you only need to apply the Settings for MaxResults to limit the number of returned entries. The NextToken value in the response is used as the token to query the next page. When querying subsequent pages, set the NextToken parameter to the NextToken value obtained from the previous response, and apply the Settings for MaxResults to limit the number of returned entries. If there are no more pages, NextToken is not returned. The maximum value of MaxResults is 100.
     * - Method 2: Use the PageSize Settings to specify the number of entries returned per page during paging, and use the PageNumber Settings to specify the page number.
     * You can use only one of the two methods. Method 1 is recommended when a large number of entries are returned. If the Settings for MaxResults or NextToken are applied, the PageSize and PageNumber request parameters become invalid.
     *
     * @param request - ListInventorySynchronizationJobsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListInventorySynchronizationJobsResponse
     *
     * @param ListInventorySynchronizationJobsRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return ListInventorySynchronizationJobsResponse
     */
    public function listInventorySynchronizationJobsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->inventorySourceIds) {
            @$query['InventorySourceIds'] = $request->inventorySourceIds;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListInventorySynchronizationJobs',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListInventorySynchronizationJobsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries resource synchronization tasks.
     *
     * @remarks
     * You can use one of the following two methods to view the returned data:
     * - Method 1: When querying the first page during paging in a paged query, you only need to apply the Settings for MaxResults to limit the number of returned entries. The NextToken value in the response is used as the token to query the next page. When querying subsequent pages, set the NextToken parameter to the NextToken value obtained from the previous response, and apply the Settings for MaxResults to limit the number of returned entries. If there are no more pages, NextToken is not returned. The maximum value of MaxResults is 100.
     * - Method 2: Use the PageSize Settings to specify the number of entries returned per page during paging, and use the PageNumber Settings to specify the page number.
     * You can use only one of the two methods. Method 1 is recommended when a large number of entries are returned. If the Settings for MaxResults or NextToken are applied, the PageSize and PageNumber request parameters become invalid.
     *
     * @param request - ListInventorySynchronizationJobsRequest
     *
     * @returns ListInventorySynchronizationJobsResponse
     *
     * @param ListInventorySynchronizationJobsRequest $request
     *
     * @return ListInventorySynchronizationJobsResponse
     */
    public function listInventorySynchronizationJobs($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listInventorySynchronizationJobsWithOptions($request, $runtime);
    }

    /**
     * Queries the list of regions where IDaaS EIAM supports creating network endpoints.
     *
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListNetworkAccessEndpointAvailableRegionsResponse
     *
     * @param RuntimeOptions $runtime
     *
     * @return ListNetworkAccessEndpointAvailableRegionsResponse
     */
    public function listNetworkAccessEndpointAvailableRegionsWithOptions($runtime)
    {
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'ListNetworkAccessEndpointAvailableRegions',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListNetworkAccessEndpointAvailableRegionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of regions where IDaaS EIAM supports creating network endpoints.
     *
     * @returns ListNetworkAccessEndpointAvailableRegionsResponse
     *
     * @return ListNetworkAccessEndpointAvailableRegionsResponse
     */
    public function listNetworkAccessEndpointAvailableRegions()
    {
        $runtime = new RuntimeOptions([]);

        return $this->listNetworkAccessEndpointAvailableRegionsWithOptions($runtime);
    }

    /**
     * Queries the list of zones that support the creation of network endpoints in a specified region for IDaaS EIAM.
     *
     * @param request - ListNetworkAccessEndpointAvailableZonesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListNetworkAccessEndpointAvailableZonesResponse
     *
     * @param ListNetworkAccessEndpointAvailableZonesRequest $request
     * @param RuntimeOptions                                 $runtime
     *
     * @return ListNetworkAccessEndpointAvailableZonesResponse
     */
    public function listNetworkAccessEndpointAvailableZonesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->naeRegionId) {
            @$query['NaeRegionId'] = $request->naeRegionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListNetworkAccessEndpointAvailableZones',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListNetworkAccessEndpointAvailableZonesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of zones that support the creation of network endpoints in a specified region for IDaaS EIAM.
     *
     * @param request - ListNetworkAccessEndpointAvailableZonesRequest
     *
     * @returns ListNetworkAccessEndpointAvailableZonesResponse
     *
     * @param ListNetworkAccessEndpointAvailableZonesRequest $request
     *
     * @return ListNetworkAccessEndpointAvailableZonesResponse
     */
    public function listNetworkAccessEndpointAvailableZones($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listNetworkAccessEndpointAvailableZonesWithOptions($request, $runtime);
    }

    /**
     * Queries the network access endpoints of an IDaaS EIAM instance.
     *
     * @param request - ListNetworkAccessEndpointsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListNetworkAccessEndpointsResponse
     *
     * @param ListNetworkAccessEndpointsRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return ListNetworkAccessEndpointsResponse
     */
    public function listNetworkAccessEndpointsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->networkAccessEndpointStatus) {
            @$query['NetworkAccessEndpointStatus'] = $request->networkAccessEndpointStatus;
        }

        if (null !== $request->networkAccessEndpointType) {
            @$query['NetworkAccessEndpointType'] = $request->networkAccessEndpointType;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->vpcId) {
            @$query['VpcId'] = $request->vpcId;
        }

        if (null !== $request->vpcRegionId) {
            @$query['VpcRegionId'] = $request->vpcRegionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListNetworkAccessEndpoints',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListNetworkAccessEndpointsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the network access endpoints of an IDaaS EIAM instance.
     *
     * @param request - ListNetworkAccessEndpointsRequest
     *
     * @returns ListNetworkAccessEndpointsResponse
     *
     * @param ListNetworkAccessEndpointsRequest $request
     *
     * @return ListNetworkAccessEndpointsResponse
     */
    public function listNetworkAccessEndpoints($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listNetworkAccessEndpointsWithOptions($request, $runtime);
    }

    /**
     * Queries the list of access paths under a specified network access endpoint.
     *
     * @param request - ListNetworkAccessPathsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListNetworkAccessPathsResponse
     *
     * @param ListNetworkAccessPathsRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ListNetworkAccessPathsResponse
     */
    public function listNetworkAccessPathsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->networkAccessEndpointId) {
            @$query['NetworkAccessEndpointId'] = $request->networkAccessEndpointId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListNetworkAccessPaths',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListNetworkAccessPathsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of access paths under a specified network access endpoint.
     *
     * @param request - ListNetworkAccessPathsRequest
     *
     * @returns ListNetworkAccessPathsResponse
     *
     * @param ListNetworkAccessPathsRequest $request
     *
     * @return ListNetworkAccessPathsResponse
     */
    public function listNetworkAccessPaths($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listNetworkAccessPathsWithOptions($request, $runtime);
    }

    /**
     * Queries network zone objects.
     *
     * @param request - ListNetworkZonesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListNetworkZonesResponse
     *
     * @param ListNetworkZonesRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ListNetworkZonesResponse
     */
    public function listNetworkZonesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->networkZoneIds) {
            @$query['NetworkZoneIds'] = $request->networkZoneIds;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->previousToken) {
            @$query['PreviousToken'] = $request->previousToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListNetworkZones',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListNetworkZonesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries network zone objects.
     *
     * @param request - ListNetworkZonesRequest
     *
     * @returns ListNetworkZonesResponse
     *
     * @param ListNetworkZonesRequest $request
     *
     * @return ListNetworkZonesResponse
     */
    public function listNetworkZones($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listNetworkZonesWithOptions($request, $runtime);
    }

    /**
     * Lists all ancestor organizations of a specified EIAM organization. The returned organization list is sorted in hierarchical order from the top level to the bottom level.
     *
     * @param request - ListOrganizationalUnitParentsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListOrganizationalUnitParentsResponse
     *
     * @param ListOrganizationalUnitParentsRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return ListOrganizationalUnitParentsResponse
     */
    public function listOrganizationalUnitParentsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->organizationalUnitId) {
            @$query['OrganizationalUnitId'] = $request->organizationalUnitId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListOrganizationalUnitParents',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListOrganizationalUnitParentsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists all ancestor organizations of a specified EIAM organization. The returned organization list is sorted in hierarchical order from the top level to the bottom level.
     *
     * @param request - ListOrganizationalUnitParentsRequest
     *
     * @returns ListOrganizationalUnitParentsResponse
     *
     * @param ListOrganizationalUnitParentsRequest $request
     *
     * @return ListOrganizationalUnitParentsResponse
     */
    public function listOrganizationalUnitParents($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listOrganizationalUnitParentsWithOptions($request, $runtime);
    }

    /**
     * Queries EIAM organizational units by using paging.
     *
     * @param request - ListOrganizationalUnitsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListOrganizationalUnitsResponse
     *
     * @param ListOrganizationalUnitsRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return ListOrganizationalUnitsResponse
     */
    public function listOrganizationalUnitsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->organizationalUnitIds) {
            @$query['OrganizationalUnitIds'] = $request->organizationalUnitIds;
        }

        if (null !== $request->organizationalUnitName) {
            @$query['OrganizationalUnitName'] = $request->organizationalUnitName;
        }

        if (null !== $request->organizationalUnitNameStartsWith) {
            @$query['OrganizationalUnitNameStartsWith'] = $request->organizationalUnitNameStartsWith;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->parentId) {
            @$query['ParentId'] = $request->parentId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListOrganizationalUnits',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListOrganizationalUnitsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries EIAM organizational units by using paging.
     *
     * @param request - ListOrganizationalUnitsRequest
     *
     * @returns ListOrganizationalUnitsResponse
     *
     * @param ListOrganizationalUnitsRequest $request
     *
     * @return ListOrganizationalUnitsResponse
     */
    public function listOrganizationalUnits($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listOrganizationalUnitsWithOptions($request, $runtime);
    }

    /**
     * Calls the ListOrganizationalUnitsForApplication operation to query the list of organizational units that an application is authorized to access by using paging. The response includes organizational unit IDs. To obtain detailed information about an organizational unit, call the GetOrganizationalUnit operation.
     *
     * @param request - ListOrganizationalUnitsForApplicationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListOrganizationalUnitsForApplicationResponse
     *
     * @param ListOrganizationalUnitsForApplicationRequest $request
     * @param RuntimeOptions                               $runtime
     *
     * @return ListOrganizationalUnitsForApplicationResponse
     */
    public function listOrganizationalUnitsForApplicationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->applicationRoleId) {
            @$query['ApplicationRoleId'] = $request->applicationRoleId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->organizationalUnitIds) {
            @$query['OrganizationalUnitIds'] = $request->organizationalUnitIds;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListOrganizationalUnitsForApplication',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListOrganizationalUnitsForApplicationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the ListOrganizationalUnitsForApplication operation to query the list of organizational units that an application is authorized to access by using paging. The response includes organizational unit IDs. To obtain detailed information about an organizational unit, call the GetOrganizationalUnit operation.
     *
     * @param request - ListOrganizationalUnitsForApplicationRequest
     *
     * @returns ListOrganizationalUnitsForApplicationResponse
     *
     * @param ListOrganizationalUnitsForApplicationRequest $request
     *
     * @return ListOrganizationalUnitsForApplicationResponse
     */
    public function listOrganizationalUnitsForApplication($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listOrganizationalUnitsForApplicationWithOptions($request, $runtime);
    }

    /**
     * Queries the list of scopes authorized by the current resource server to organizations by using a cursor.
     *
     * @param request - ListOrganizationalUnitsForResourceServerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListOrganizationalUnitsForResourceServerResponse
     *
     * @param ListOrganizationalUnitsForResourceServerRequest $request
     * @param RuntimeOptions                                  $runtime
     *
     * @return ListOrganizationalUnitsForResourceServerResponse
     */
    public function listOrganizationalUnitsForResourceServerWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->filter) {
            @$query['Filter'] = $request->filter;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->resourceServerScopeId) {
            @$query['ResourceServerScopeId'] = $request->resourceServerScopeId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListOrganizationalUnitsForResourceServer',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListOrganizationalUnitsForResourceServerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of scopes authorized by the current resource server to organizations by using a cursor.
     *
     * @param request - ListOrganizationalUnitsForResourceServerRequest
     *
     * @returns ListOrganizationalUnitsForResourceServerResponse
     *
     * @param ListOrganizationalUnitsForResourceServerRequest $request
     *
     * @return ListOrganizationalUnitsForResourceServerResponse
     */
    public function listOrganizationalUnitsForResourceServer($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listOrganizationalUnitsForResourceServerWithOptions($request, $runtime);
    }

    /**
     * Queries a list of supported Alibaba Cloud regions.
     *
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListRegionsResponse
     *
     * @param RuntimeOptions $runtime
     *
     * @return ListRegionsResponse
     */
    public function listRegionsWithOptions($runtime)
    {
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'ListRegions',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListRegionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of supported Alibaba Cloud regions.
     *
     * @returns ListRegionsResponse
     *
     * @return ListRegionsResponse
     */
    public function listRegions()
    {
        $runtime = new RuntimeOptions([]);

        return $this->listRegionsWithOptions($runtime);
    }

    /**
     * Queries the scope permissions of a specified resource server by using a cursor.
     *
     * @param request - ListResourceServerScopesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListResourceServerScopesResponse
     *
     * @param ListResourceServerScopesRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return ListResourceServerScopesResponse
     */
    public function listResourceServerScopesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->authorizationType) {
            @$query['AuthorizationType'] = $request->authorizationType;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->previousToken) {
            @$query['PreviousToken'] = $request->previousToken;
        }

        if (null !== $request->resourceServerScopeIds) {
            @$query['ResourceServerScopeIds'] = $request->resourceServerScopeIds;
        }

        if (null !== $request->resourceServerScopeName) {
            @$query['ResourceServerScopeName'] = $request->resourceServerScopeName;
        }

        if (null !== $request->resourceServerScopeType) {
            @$query['ResourceServerScopeType'] = $request->resourceServerScopeType;
        }

        if (null !== $request->resourceServerScopeValue) {
            @$query['ResourceServerScopeValue'] = $request->resourceServerScopeValue;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListResourceServerScopes',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListResourceServerScopesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the scope permissions of a specified resource server by using a cursor.
     *
     * @param request - ListResourceServerScopesRequest
     *
     * @returns ListResourceServerScopesResponse
     *
     * @param ListResourceServerScopesRequest $request
     *
     * @return ListResourceServerScopesResponse
     */
    public function listResourceServerScopes($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listResourceServerScopesWithOptions($request, $runtime);
    }

    /**
     * Queries the list of ResourceServer and Scope permissions granted to the current account by using a cursor.
     *
     * @param request - ListResourceServersForUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListResourceServersForUserResponse
     *
     * @param ListResourceServersForUserRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return ListResourceServersForUserResponse
     */
    public function listResourceServersForUserWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->filter) {
            @$query['Filter'] = $request->filter;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListResourceServersForUser',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListResourceServersForUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of ResourceServer and Scope permissions granted to the current account by using a cursor.
     *
     * @param request - ListResourceServersForUserRequest
     *
     * @returns ListResourceServersForUserResponse
     *
     * @param ListResourceServersForUserRequest $request
     *
     * @return ListResourceServersForUserResponse
     */
    public function listResourceServersForUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listResourceServersForUserWithOptions($request, $runtime);
    }

    /**
     * Lists the details of synchronization tasks.
     *
     * @remarks
     * You can use one of the following methods to view the returned data:
     * - Method 1: When using paging in a paged query for the first page, you only need to configure the Settings for MaxResults to limit the number of returned entries. The NextToken in the response is used as the token for querying the next page. When querying subsequent pages, set the NextToken parameter to the NextToken value obtained from the previous response as the query token, and configure the Settings for MaxResults to limit the number of returned entries. If there is no next page, NextToken is not returned. The maximum value of MaxResults is 100.
     * - Method 2: Specify the Settings for PageSize to determine the number of entries returned per page during paging, and specify the Settings for PageNumber to determine the page number.
     * You can use only one of the two methods. When a large number of entries are returned, Method 1 is recommended. If the Settings for MaxResults or NextToken are configured, the PageSize and PageNumber request parameters become invalid.
     *
     * @param request - ListSynchronizationJobsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListSynchronizationJobsResponse
     *
     * @param ListSynchronizationJobsRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return ListSynchronizationJobsResponse
     */
    public function listSynchronizationJobsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->direction) {
            @$query['Direction'] = $request->direction;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->filters) {
            @$query['Filters'] = $request->filters;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->targetIds) {
            @$query['TargetIds'] = $request->targetIds;
        }

        if (null !== $request->targetType) {
            @$query['TargetType'] = $request->targetType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListSynchronizationJobs',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListSynchronizationJobsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the details of synchronization tasks.
     *
     * @remarks
     * You can use one of the following methods to view the returned data:
     * - Method 1: When using paging in a paged query for the first page, you only need to configure the Settings for MaxResults to limit the number of returned entries. The NextToken in the response is used as the token for querying the next page. When querying subsequent pages, set the NextToken parameter to the NextToken value obtained from the previous response as the query token, and configure the Settings for MaxResults to limit the number of returned entries. If there is no next page, NextToken is not returned. The maximum value of MaxResults is 100.
     * - Method 2: Specify the Settings for PageSize to determine the number of entries returned per page during paging, and specify the Settings for PageNumber to determine the page number.
     * You can use only one of the two methods. When a large number of entries are returned, Method 1 is recommended. If the Settings for MaxResults or NextToken are configured, the PageSize and PageNumber request parameters become invalid.
     *
     * @param request - ListSynchronizationJobsRequest
     *
     * @returns ListSynchronizationJobsResponse
     *
     * @param ListSynchronizationJobsRequest $request
     *
     * @return ListSynchronizationJobsResponse
     */
    public function listSynchronizationJobs($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listSynchronizationJobsWithOptions($request, $runtime);
    }

    /**
     * Queries the trusted origins in a specified EIAM instance.
     *
     * @remarks
     * Queries the trusted origins in a specified EIAM instance.
     *
     * @param request - ListTrustedOriginsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTrustedOriginsResponse
     *
     * @param ListTrustedOriginsRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return ListTrustedOriginsResponse
     */
    public function listTrustedOriginsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->origin) {
            @$query['Origin'] = $request->origin;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->trustOriginName) {
            @$query['TrustOriginName'] = $request->trustOriginName;
        }

        if (null !== $request->trustedOriginScene) {
            @$query['TrustedOriginScene'] = $request->trustedOriginScene;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListTrustedOrigins',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListTrustedOriginsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the trusted origins in a specified EIAM instance.
     *
     * @remarks
     * Queries the trusted origins in a specified EIAM instance.
     *
     * @param request - ListTrustedOriginsRequest
     *
     * @returns ListTrustedOriginsResponse
     *
     * @param ListTrustedOriginsRequest $request
     *
     * @return ListTrustedOriginsResponse
     */
    public function listTrustedOrigins($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listTrustedOriginsWithOptions($request, $runtime);
    }

    /**
     * Queries the bindings of third-party logon accounts.
     *
     * @remarks
     * This operation queries only the direct permissions of an organization, namely the applications directly assigned to the organization. When you call this operation, you can filter applications by using the **ApplicationIds** parameter.
     *
     * @param request - ListUserAuthnSourceMappingsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListUserAuthnSourceMappingsResponse
     *
     * @param ListUserAuthnSourceMappingsRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return ListUserAuthnSourceMappingsResponse
     */
    public function listUserAuthnSourceMappingsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->identityProviderId) {
            @$query['IdentityProviderId'] = $request->identityProviderId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->previousToken) {
            @$query['PreviousToken'] = $request->previousToken;
        }

        if (null !== $request->userExternalId) {
            @$query['UserExternalId'] = $request->userExternalId;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListUserAuthnSourceMappings',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListUserAuthnSourceMappingsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the bindings of third-party logon accounts.
     *
     * @remarks
     * This operation queries only the direct permissions of an organization, namely the applications directly assigned to the organization. When you call this operation, you can filter applications by using the **ApplicationIds** parameter.
     *
     * @param request - ListUserAuthnSourceMappingsRequest
     *
     * @returns ListUserAuthnSourceMappingsResponse
     *
     * @param ListUserAuthnSourceMappingsRequest $request
     *
     * @return ListUserAuthnSourceMappingsResponse
     */
    public function listUserAuthnSourceMappings($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listUserAuthnSourceMappingsWithOptions($request, $runtime);
    }

    /**
     * Queries EIAM account information by using paging.
     *
     * @remarks
     * This operation queries only the direct permissions of the organization, which are the applications directly assigned to the organization. When you call this operation, you can use the **ApplicationIds** parameter to filter applications.
     *
     * @param request - ListUsersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListUsersResponse
     *
     * @param ListUsersRequest $request
     * @param RuntimeOptions   $runtime
     *
     * @return ListUsersResponse
     */
    public function listUsersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->displayNameStartsWith) {
            @$query['DisplayNameStartsWith'] = $request->displayNameStartsWith;
        }

        if (null !== $request->email) {
            @$query['Email'] = $request->email;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->organizationalUnitId) {
            @$query['OrganizationalUnitId'] = $request->organizationalUnitId;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->phoneRegion) {
            @$query['PhoneRegion'] = $request->phoneRegion;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->userExternalId) {
            @$query['UserExternalId'] = $request->userExternalId;
        }

        if (null !== $request->userIds) {
            @$query['UserIds'] = $request->userIds;
        }

        if (null !== $request->userSourceId) {
            @$query['UserSourceId'] = $request->userSourceId;
        }

        if (null !== $request->userSourceType) {
            @$query['UserSourceType'] = $request->userSourceType;
        }

        if (null !== $request->usernameStartsWith) {
            @$query['UsernameStartsWith'] = $request->usernameStartsWith;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListUsers',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries EIAM account information by using paging.
     *
     * @remarks
     * This operation queries only the direct permissions of the organization, which are the applications directly assigned to the organization. When you call this operation, you can use the **ApplicationIds** parameter to filter applications.
     *
     * @param request - ListUsersRequest
     *
     * @returns ListUsersResponse
     *
     * @param ListUsersRequest $request
     *
     * @return ListUsersResponse
     */
    public function listUsers($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listUsersWithOptions($request, $runtime);
    }

    /**
     * Invokes the ListUsersForApplication operation to perform a paging query on the list of accounts authorized to access an application. The response includes account IDs. To obtain detailed account information, invoke the GetUser operation.
     *
     * @param request - ListUsersForApplicationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListUsersForApplicationResponse
     *
     * @param ListUsersForApplicationRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return ListUsersForApplicationResponse
     */
    public function listUsersForApplicationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->applicationRoleId) {
            @$query['ApplicationRoleId'] = $request->applicationRoleId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->userIds) {
            @$query['UserIds'] = $request->userIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListUsersForApplication',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListUsersForApplicationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Invokes the ListUsersForApplication operation to perform a paging query on the list of accounts authorized to access an application. The response includes account IDs. To obtain detailed account information, invoke the GetUser operation.
     *
     * @param request - ListUsersForApplicationRequest
     *
     * @returns ListUsersForApplicationResponse
     *
     * @param ListUsersForApplicationRequest $request
     *
     * @return ListUsersForApplicationResponse
     */
    public function listUsersForApplication($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listUsersForApplicationWithOptions($request, $runtime);
    }

    /**
     * Lists the accounts associated with an authorization rule.
     *
     * @param request - ListUsersForAuthorizationRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListUsersForAuthorizationRuleResponse
     *
     * @param ListUsersForAuthorizationRuleRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return ListUsersForAuthorizationRuleResponse
     */
    public function listUsersForAuthorizationRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authorizationRuleId) {
            @$query['AuthorizationRuleId'] = $request->authorizationRuleId;
        }

        if (null !== $request->filter) {
            @$query['Filter'] = $request->filter;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListUsersForAuthorizationRule',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListUsersForAuthorizationRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the accounts associated with an authorization rule.
     *
     * @param request - ListUsersForAuthorizationRuleRequest
     *
     * @returns ListUsersForAuthorizationRuleResponse
     *
     * @param ListUsersForAuthorizationRuleRequest $request
     *
     * @return ListUsersForAuthorizationRuleResponse
     */
    public function listUsersForAuthorizationRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listUsersForAuthorizationRuleWithOptions($request, $runtime);
    }

    /**
     * Queries the accounts in a specified EIAM account group.
     *
     * @param request - ListUsersForGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListUsersForGroupResponse
     *
     * @param ListUsersForGroupRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return ListUsersForGroupResponse
     */
    public function listUsersForGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->userIds) {
            @$query['UserIds'] = $request->userIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListUsersForGroup',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListUsersForGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the accounts in a specified EIAM account group.
     *
     * @param request - ListUsersForGroupRequest
     *
     * @returns ListUsersForGroupResponse
     *
     * @param ListUsersForGroupRequest $request
     *
     * @return ListUsersForGroupResponse
     */
    public function listUsersForGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listUsersForGroupWithOptions($request, $runtime);
    }

    /**
     * Queries the scopes authorized by the current resource server to accounts by using a cursor.
     *
     * @param request - ListUsersForResourceServerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListUsersForResourceServerResponse
     *
     * @param ListUsersForResourceServerRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return ListUsersForResourceServerResponse
     */
    public function listUsersForResourceServerWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->filter) {
            @$query['Filter'] = $request->filter;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->resourceServerScopeId) {
            @$query['ResourceServerScopeId'] = $request->resourceServerScopeId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListUsersForResourceServer',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListUsersForResourceServerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the scopes authorized by the current resource server to accounts by using a cursor.
     *
     * @param request - ListUsersForResourceServerRequest
     *
     * @returns ListUsersForResourceServerResponse
     *
     * @param ListUsersForResourceServerRequest $request
     *
     * @return ListUsersForResourceServerResponse
     */
    public function listUsersForResourceServer($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listUsersForResourceServerWithOptions($request, $runtime);
    }

    /**
     * Retrieves the client secret of an EIAM application. The returned secret is not masked. To retrieve masked secrets, call the ListApplicationClientSecrets operation.
     *
     * @param request - ObtainApplicationClientSecretRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ObtainApplicationClientSecretResponse
     *
     * @param ObtainApplicationClientSecretRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return ObtainApplicationClientSecretResponse
     */
    public function obtainApplicationClientSecretWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->secretId) {
            @$query['SecretId'] = $request->secretId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ObtainApplicationClientSecret',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ObtainApplicationClientSecretResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the client secret of an EIAM application. The returned secret is not masked. To retrieve masked secrets, call the ListApplicationClientSecrets operation.
     *
     * @param request - ObtainApplicationClientSecretRequest
     *
     * @returns ObtainApplicationClientSecretResponse
     *
     * @param ObtainApplicationClientSecretRequest $request
     *
     * @return ObtainApplicationClientSecretResponse
     */
    public function obtainApplicationClientSecret($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->obtainApplicationClientSecretWithOptions($request, $runtime);
    }

    /**
     * Queries the specified application token.
     *
     * @remarks
     * When an application is changed from the enabled state to the disabled state, all features of the application, such as SSO and account synchronization, become unavailable. Make sure that you are aware of the potential risks of this operation.
     *
     * @param request - ObtainApplicationTokenRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ObtainApplicationTokenResponse
     *
     * @param ObtainApplicationTokenRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ObtainApplicationTokenResponse
     */
    public function obtainApplicationTokenWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->applicationTokenId) {
            @$query['ApplicationTokenId'] = $request->applicationTokenId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ObtainApplicationToken',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ObtainApplicationTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the specified application token.
     *
     * @remarks
     * When an application is changed from the enabled state to the disabled state, all features of the application, such as SSO and account synchronization, become unavailable. Make sure that you are aware of the potential risks of this operation.
     *
     * @param request - ObtainApplicationTokenRequest
     *
     * @returns ObtainApplicationTokenResponse
     *
     * @param ObtainApplicationTokenRequest $request
     *
     * @return ObtainApplicationTokenResponse
     */
    public function obtainApplicationToken($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->obtainApplicationTokenWithOptions($request, $runtime);
    }

    /**
     * Queries a credential resource that contains sensitive information.
     *
     * @param request - ObtainCredentialRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ObtainCredentialResponse
     *
     * @param ObtainCredentialRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ObtainCredentialResponse
     */
    public function obtainCredentialWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->credentialId) {
            @$query['CredentialId'] = $request->credentialId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ObtainCredential',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ObtainCredentialResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a credential resource that contains sensitive information.
     *
     * @param request - ObtainCredentialRequest
     *
     * @returns ObtainCredentialResponse
     *
     * @param ObtainCredentialRequest $request
     *
     * @return ObtainCredentialResponse
     */
    public function obtainCredential($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->obtainCredentialWithOptions($request, $runtime);
    }

    /**
     * Queries the proxy token of an EIAM instance domain name.
     *
     * @param request - ObtainDomainProxyTokenRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ObtainDomainProxyTokenResponse
     *
     * @param ObtainDomainProxyTokenRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ObtainDomainProxyTokenResponse
     */
    public function obtainDomainProxyTokenWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->domainId) {
            @$query['DomainId'] = $request->domainId;
        }

        if (null !== $request->domainProxyTokenId) {
            @$query['DomainProxyTokenId'] = $request->domainProxyTokenId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ObtainDomainProxyToken',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ObtainDomainProxyTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the proxy token of an EIAM instance domain name.
     *
     * @param request - ObtainDomainProxyTokenRequest
     *
     * @returns ObtainDomainProxyTokenResponse
     *
     * @param ObtainDomainProxyTokenRequest $request
     *
     * @return ObtainDomainProxyTokenResponse
     */
    public function obtainDomainProxyToken($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->obtainDomainProxyTokenWithOptions($request, $runtime);
    }

    /**
     * Deletes the application account of a specified employee under the current application.
     *
     * @remarks
     * This operation retrieves only the direct permissions of the organization, which are the applications directly assigned to the organization. When you call this operation, you can filter applications by using the **ApplicationIds** parameter.
     *
     * @param request - RemoveApplicationAccountFromUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveApplicationAccountFromUserResponse
     *
     * @param RemoveApplicationAccountFromUserRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return RemoveApplicationAccountFromUserResponse
     */
    public function removeApplicationAccountFromUserWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationAccountId) {
            @$query['ApplicationAccountId'] = $request->applicationAccountId;
        }

        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RemoveApplicationAccountFromUser',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RemoveApplicationAccountFromUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes the application account of a specified employee under the current application.
     *
     * @remarks
     * This operation retrieves only the direct permissions of the organization, which are the applications directly assigned to the organization. When you call this operation, you can filter applications by using the **ApplicationIds** parameter.
     *
     * @param request - RemoveApplicationAccountFromUserRequest
     *
     * @returns RemoveApplicationAccountFromUserResponse
     *
     * @param RemoveApplicationAccountFromUserRequest $request
     *
     * @return RemoveApplicationAccountFromUserResponse
     */
    public function removeApplicationAccountFromUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->removeApplicationAccountFromUserWithOptions($request, $runtime);
    }

    /**
     * Removes an application from an authorization rule.
     *
     * @param request - RemoveApplicationFromAuthorizationRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveApplicationFromAuthorizationRuleResponse
     *
     * @param RemoveApplicationFromAuthorizationRuleRequest $request
     * @param RuntimeOptions                                $runtime
     *
     * @return RemoveApplicationFromAuthorizationRuleResponse
     */
    public function removeApplicationFromAuthorizationRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->authorizationRuleId) {
            @$query['AuthorizationRuleId'] = $request->authorizationRuleId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RemoveApplicationFromAuthorizationRule',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RemoveApplicationFromAuthorizationRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes an application from an authorization rule.
     *
     * @param request - RemoveApplicationFromAuthorizationRuleRequest
     *
     * @returns RemoveApplicationFromAuthorizationRuleResponse
     *
     * @param RemoveApplicationFromAuthorizationRuleRequest $request
     *
     * @return RemoveApplicationFromAuthorizationRuleResponse
     */
    public function removeApplicationFromAuthorizationRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->removeApplicationFromAuthorizationRuleWithOptions($request, $runtime);
    }

    /**
     * Removes custom privacy policies associated with a brand.
     *
     * @param request - RemoveCustomPrivacyPoliciesFromBrandRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveCustomPrivacyPoliciesFromBrandResponse
     *
     * @param RemoveCustomPrivacyPoliciesFromBrandRequest $request
     * @param RuntimeOptions                              $runtime
     *
     * @return RemoveCustomPrivacyPoliciesFromBrandResponse
     */
    public function removeCustomPrivacyPoliciesFromBrandWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->brandId) {
            @$query['BrandId'] = $request->brandId;
        }

        if (null !== $request->customPrivacyPolicyIds) {
            @$query['CustomPrivacyPolicyIds'] = $request->customPrivacyPolicyIds;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RemoveCustomPrivacyPoliciesFromBrand',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RemoveCustomPrivacyPoliciesFromBrandResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes custom privacy policies associated with a brand.
     *
     * @param request - RemoveCustomPrivacyPoliciesFromBrandRequest
     *
     * @returns RemoveCustomPrivacyPoliciesFromBrandResponse
     *
     * @param RemoveCustomPrivacyPoliciesFromBrandRequest $request
     *
     * @return RemoveCustomPrivacyPoliciesFromBrandResponse
     */
    public function removeCustomPrivacyPoliciesFromBrand($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->removeCustomPrivacyPoliciesFromBrandWithOptions($request, $runtime);
    }

    /**
     * Removes a group from an authorization rule.
     *
     * @param request - RemoveGroupFromAuthorizationRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveGroupFromAuthorizationRuleResponse
     *
     * @param RemoveGroupFromAuthorizationRuleRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return RemoveGroupFromAuthorizationRuleResponse
     */
    public function removeGroupFromAuthorizationRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authorizationRuleId) {
            @$query['AuthorizationRuleId'] = $request->authorizationRuleId;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RemoveGroupFromAuthorizationRule',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RemoveGroupFromAuthorizationRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes a group from an authorization rule.
     *
     * @param request - RemoveGroupFromAuthorizationRuleRequest
     *
     * @returns RemoveGroupFromAuthorizationRuleResponse
     *
     * @param RemoveGroupFromAuthorizationRuleRequest $request
     *
     * @return RemoveGroupFromAuthorizationRuleResponse
     */
    public function removeGroupFromAuthorizationRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->removeGroupFromAuthorizationRuleWithOptions($request, $runtime);
    }

    /**
     * Removes an account from an authorization rule.
     *
     * @param request - RemoveUserFromAuthorizationRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveUserFromAuthorizationRuleResponse
     *
     * @param RemoveUserFromAuthorizationRuleRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return RemoveUserFromAuthorizationRuleResponse
     */
    public function removeUserFromAuthorizationRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authorizationRuleId) {
            @$query['AuthorizationRuleId'] = $request->authorizationRuleId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RemoveUserFromAuthorizationRule',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RemoveUserFromAuthorizationRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes an account from an authorization rule.
     *
     * @param request - RemoveUserFromAuthorizationRuleRequest
     *
     * @returns RemoveUserFromAuthorizationRuleResponse
     *
     * @param RemoveUserFromAuthorizationRuleRequest $request
     *
     * @return RemoveUserFromAuthorizationRuleResponse
     */
    public function removeUserFromAuthorizationRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->removeUserFromAuthorizationRuleWithOptions($request, $runtime);
    }

    /**
     * Removes an Employee Identity and Access Management (EIAM) account from multiple EIAM organizations of Identity as a Service (IDaaS). You cannot remove an account from a primary organization.
     *
     * @param request - RemoveUserFromOrganizationalUnitsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveUserFromOrganizationalUnitsResponse
     *
     * @param RemoveUserFromOrganizationalUnitsRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return RemoveUserFromOrganizationalUnitsResponse
     */
    public function removeUserFromOrganizationalUnitsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->organizationalUnitIds) {
            @$query['OrganizationalUnitIds'] = $request->organizationalUnitIds;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RemoveUserFromOrganizationalUnits',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RemoveUserFromOrganizationalUnitsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes an Employee Identity and Access Management (EIAM) account from multiple EIAM organizations of Identity as a Service (IDaaS). You cannot remove an account from a primary organization.
     *
     * @param request - RemoveUserFromOrganizationalUnitsRequest
     *
     * @returns RemoveUserFromOrganizationalUnitsResponse
     *
     * @param RemoveUserFromOrganizationalUnitsRequest $request
     *
     * @return RemoveUserFromOrganizationalUnitsResponse
     */
    public function removeUserFromOrganizationalUnits($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->removeUserFromOrganizationalUnitsWithOptions($request, $runtime);
    }

    /**
     * Removes multiple EIAM accounts from a specified EIAM account group.
     *
     * @param request - RemoveUsersFromGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveUsersFromGroupResponse
     *
     * @param RemoveUsersFromGroupRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return RemoveUsersFromGroupResponse
     */
    public function removeUsersFromGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->userIds) {
            @$query['UserIds'] = $request->userIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RemoveUsersFromGroup',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RemoveUsersFromGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes multiple EIAM accounts from a specified EIAM account group.
     *
     * @param request - RemoveUsersFromGroupRequest
     *
     * @returns RemoveUsersFromGroupResponse
     *
     * @param RemoveUsersFromGroupRequest $request
     *
     * @return RemoveUsersFromGroupResponse
     */
    public function removeUsersFromGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->removeUsersFromGroupWithOptions($request, $runtime);
    }

    /**
     * Renews the Free Edition.
     *
     * @param request - RenewFreeLicenseEndTimeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RenewFreeLicenseEndTimeResponse
     *
     * @param RenewFreeLicenseEndTimeRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return RenewFreeLicenseEndTimeResponse
     */
    public function renewFreeLicenseEndTimeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RenewFreeLicenseEndTime',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RenewFreeLicenseEndTimeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Renews the Free Edition.
     *
     * @param request - RenewFreeLicenseEndTimeRequest
     *
     * @returns RenewFreeLicenseEndTimeResponse
     *
     * @param RenewFreeLicenseEndTimeRequest $request
     *
     * @return RenewFreeLicenseEndTimeResponse
     */
    public function renewFreeLicenseEndTime($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->renewFreeLicenseEndTimeWithOptions($request, $runtime);
    }

    /**
     * Revokes access to an application for multiple EIAM groups in batches.
     *
     * @param request - RevokeApplicationFromGroupsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RevokeApplicationFromGroupsResponse
     *
     * @param RevokeApplicationFromGroupsRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return RevokeApplicationFromGroupsResponse
     */
    public function revokeApplicationFromGroupsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->applicationRoleId) {
            @$query['ApplicationRoleId'] = $request->applicationRoleId;
        }

        if (null !== $request->groupIds) {
            @$query['GroupIds'] = $request->groupIds;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RevokeApplicationFromGroups',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RevokeApplicationFromGroupsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Revokes access to an application for multiple EIAM groups in batches.
     *
     * @param request - RevokeApplicationFromGroupsRequest
     *
     * @returns RevokeApplicationFromGroupsResponse
     *
     * @param RevokeApplicationFromGroupsRequest $request
     *
     * @return RevokeApplicationFromGroupsResponse
     */
    public function revokeApplicationFromGroups($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->revokeApplicationFromGroupsWithOptions($request, $runtime);
    }

    /**
     * Revokes access to an application for multiple EIAM organizational units in batches.
     *
     * @param request - RevokeApplicationFromOrganizationalUnitsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RevokeApplicationFromOrganizationalUnitsResponse
     *
     * @param RevokeApplicationFromOrganizationalUnitsRequest $request
     * @param RuntimeOptions                                  $runtime
     *
     * @return RevokeApplicationFromOrganizationalUnitsResponse
     */
    public function revokeApplicationFromOrganizationalUnitsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->applicationRoleId) {
            @$query['ApplicationRoleId'] = $request->applicationRoleId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->organizationalUnitIds) {
            @$query['OrganizationalUnitIds'] = $request->organizationalUnitIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RevokeApplicationFromOrganizationalUnits',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RevokeApplicationFromOrganizationalUnitsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Revokes access to an application for multiple EIAM organizational units in batches.
     *
     * @param request - RevokeApplicationFromOrganizationalUnitsRequest
     *
     * @returns RevokeApplicationFromOrganizationalUnitsResponse
     *
     * @param RevokeApplicationFromOrganizationalUnitsRequest $request
     *
     * @return RevokeApplicationFromOrganizationalUnitsResponse
     */
    public function revokeApplicationFromOrganizationalUnits($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->revokeApplicationFromOrganizationalUnitsWithOptions($request, $runtime);
    }

    /**
     * Revokes the access permissions of multiple EIAM accounts to an application.
     *
     * @param request - RevokeApplicationFromUsersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RevokeApplicationFromUsersResponse
     *
     * @param RevokeApplicationFromUsersRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return RevokeApplicationFromUsersResponse
     */
    public function revokeApplicationFromUsersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->applicationRoleId) {
            @$query['ApplicationRoleId'] = $request->applicationRoleId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->userIds) {
            @$query['UserIds'] = $request->userIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RevokeApplicationFromUsers',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RevokeApplicationFromUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Revokes the access permissions of multiple EIAM accounts to an application.
     *
     * @param request - RevokeApplicationFromUsersRequest
     *
     * @returns RevokeApplicationFromUsersResponse
     *
     * @param RevokeApplicationFromUsersRequest $request
     *
     * @return RevokeApplicationFromUsersResponse
     */
    public function revokeApplicationFromUsers($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->revokeApplicationFromUsersWithOptions($request, $runtime);
    }

    /**
     * Revokes the authorization granted by a specified resource server to a client application.
     *
     * @param request - RevokeResourceServerFromClientRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RevokeResourceServerFromClientResponse
     *
     * @param RevokeResourceServerFromClientRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return RevokeResourceServerFromClientResponse
     */
    public function revokeResourceServerFromClientWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientApplicationId) {
            @$query['ClientApplicationId'] = $request->clientApplicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->resourceServerApplicationId) {
            @$query['ResourceServerApplicationId'] = $request->resourceServerApplicationId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RevokeResourceServerFromClient',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RevokeResourceServerFromClientResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Revokes the authorization granted by a specified resource server to a client application.
     *
     * @param request - RevokeResourceServerFromClientRequest
     *
     * @returns RevokeResourceServerFromClientResponse
     *
     * @param RevokeResourceServerFromClientRequest $request
     *
     * @return RevokeResourceServerFromClientResponse
     */
    public function revokeResourceServerFromClient($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->revokeResourceServerFromClientWithOptions($request, $runtime);
    }

    /**
     * Revokes the authorization granted to a client application for scope permissions under a specified resource server.
     *
     * @param request - RevokeResourceServerScopesFromClientRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RevokeResourceServerScopesFromClientResponse
     *
     * @param RevokeResourceServerScopesFromClientRequest $request
     * @param RuntimeOptions                              $runtime
     *
     * @return RevokeResourceServerScopesFromClientResponse
     */
    public function revokeResourceServerScopesFromClientWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientApplicationId) {
            @$query['ClientApplicationId'] = $request->clientApplicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->resourceServerApplicationId) {
            @$query['ResourceServerApplicationId'] = $request->resourceServerApplicationId;
        }

        if (null !== $request->resourceServerScopeIds) {
            @$query['ResourceServerScopeIds'] = $request->resourceServerScopeIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RevokeResourceServerScopesFromClient',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RevokeResourceServerScopesFromClientResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Revokes the authorization granted to a client application for scope permissions under a specified resource server.
     *
     * @param request - RevokeResourceServerScopesFromClientRequest
     *
     * @returns RevokeResourceServerScopesFromClientResponse
     *
     * @param RevokeResourceServerScopesFromClientRequest $request
     *
     * @return RevokeResourceServerScopesFromClientResponse
     */
    public function revokeResourceServerScopesFromClient($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->revokeResourceServerScopesFromClientWithOptions($request, $runtime);
    }

    /**
     * Revokes the authorization of scope permissions under a specified resource server for a group.
     *
     * @param request - RevokeResourceServerScopesFromGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RevokeResourceServerScopesFromGroupResponse
     *
     * @param RevokeResourceServerScopesFromGroupRequest $request
     * @param RuntimeOptions                             $runtime
     *
     * @return RevokeResourceServerScopesFromGroupResponse
     */
    public function revokeResourceServerScopesFromGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->resourceServerScopeIds) {
            @$query['ResourceServerScopeIds'] = $request->resourceServerScopeIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RevokeResourceServerScopesFromGroup',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RevokeResourceServerScopesFromGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Revokes the authorization of scope permissions under a specified resource server for a group.
     *
     * @param request - RevokeResourceServerScopesFromGroupRequest
     *
     * @returns RevokeResourceServerScopesFromGroupResponse
     *
     * @param RevokeResourceServerScopesFromGroupRequest $request
     *
     * @return RevokeResourceServerScopesFromGroupResponse
     */
    public function revokeResourceServerScopesFromGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->revokeResourceServerScopesFromGroupWithOptions($request, $runtime);
    }

    /**
     * Revokes the authorization of scope permissions under a specified resource server for an organization.
     *
     * @param request - RevokeResourceServerScopesFromOrganizationalUnitRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RevokeResourceServerScopesFromOrganizationalUnitResponse
     *
     * @param RevokeResourceServerScopesFromOrganizationalUnitRequest $request
     * @param RuntimeOptions                                          $runtime
     *
     * @return RevokeResourceServerScopesFromOrganizationalUnitResponse
     */
    public function revokeResourceServerScopesFromOrganizationalUnitWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->organizationalUnitId) {
            @$query['OrganizationalUnitId'] = $request->organizationalUnitId;
        }

        if (null !== $request->resourceServerScopeIds) {
            @$query['ResourceServerScopeIds'] = $request->resourceServerScopeIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RevokeResourceServerScopesFromOrganizationalUnit',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RevokeResourceServerScopesFromOrganizationalUnitResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Revokes the authorization of scope permissions under a specified resource server for an organization.
     *
     * @param request - RevokeResourceServerScopesFromOrganizationalUnitRequest
     *
     * @returns RevokeResourceServerScopesFromOrganizationalUnitResponse
     *
     * @param RevokeResourceServerScopesFromOrganizationalUnitRequest $request
     *
     * @return RevokeResourceServerScopesFromOrganizationalUnitResponse
     */
    public function revokeResourceServerScopesFromOrganizationalUnit($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->revokeResourceServerScopesFromOrganizationalUnitWithOptions($request, $runtime);
    }

    /**
     * Revokes the authorization of scope permissions under a specified resource server for an account.
     *
     * @param request - RevokeResourceServerScopesFromUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RevokeResourceServerScopesFromUserResponse
     *
     * @param RevokeResourceServerScopesFromUserRequest $request
     * @param RuntimeOptions                            $runtime
     *
     * @return RevokeResourceServerScopesFromUserResponse
     */
    public function revokeResourceServerScopesFromUserWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->resourceServerScopeIds) {
            @$query['ResourceServerScopeIds'] = $request->resourceServerScopeIds;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RevokeResourceServerScopesFromUser',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RevokeResourceServerScopesFromUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Revokes the authorization of scope permissions under a specified resource server for an account.
     *
     * @param request - RevokeResourceServerScopesFromUserRequest
     *
     * @returns RevokeResourceServerScopesFromUserResponse
     *
     * @param RevokeResourceServerScopesFromUserRequest $request
     *
     * @return RevokeResourceServerScopesFromUserResponse
     */
    public function revokeResourceServerScopesFromUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->revokeResourceServerScopesFromUserWithOptions($request, $runtime);
    }

    /**
     * Runs a resource synchronization task.
     *
     * @param request - RunInventorySynchronizationJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RunInventorySynchronizationJobResponse
     *
     * @param RunInventorySynchronizationJobRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return RunInventorySynchronizationJobResponse
     */
    public function runInventorySynchronizationJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->inventorySourceId) {
            @$query['InventorySourceId'] = $request->inventorySourceId;
        }

        if (null !== $request->inventoryTypes) {
            @$query['InventoryTypes'] = $request->inventoryTypes;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RunInventorySynchronizationJob',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RunInventorySynchronizationJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Runs a resource synchronization task.
     *
     * @param request - RunInventorySynchronizationJobRequest
     *
     * @returns RunInventorySynchronizationJobResponse
     *
     * @param RunInventorySynchronizationJobRequest $request
     *
     * @return RunInventorySynchronizationJobResponse
     */
    public function runInventorySynchronizationJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->runInventorySynchronizationJobWithOptions($request, $runtime);
    }

    /**
     * Runs a synchronization task. This creates a new synchronization task and immediately executes it.
     *
     * @param request - RunSynchronizationJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RunSynchronizationJobResponse
     *
     * @param RunSynchronizationJobRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return RunSynchronizationJobResponse
     */
    public function runSynchronizationJobWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->fieldSelectionEnabled) {
            @$query['FieldSelectionEnabled'] = $request->fieldSelectionEnabled;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->passwordInitialization) {
            @$query['PasswordInitialization'] = $request->passwordInitialization;
        }

        if (null !== $request->selectedFieldNames) {
            @$query['SelectedFieldNames'] = $request->selectedFieldNames;
        }

        if (null !== $request->synchronizationScopeConfig) {
            @$query['SynchronizationScopeConfig'] = $request->synchronizationScopeConfig;
        }

        if (null !== $request->targetId) {
            @$query['TargetId'] = $request->targetId;
        }

        if (null !== $request->targetType) {
            @$query['TargetType'] = $request->targetType;
        }

        if (null !== $request->userIdentityTypes) {
            @$query['UserIdentityTypes'] = $request->userIdentityTypes;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RunSynchronizationJob',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RunSynchronizationJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Runs a synchronization task. This creates a new synchronization task and immediately executes it.
     *
     * @param request - RunSynchronizationJobRequest
     *
     * @returns RunSynchronizationJobResponse
     *
     * @param RunSynchronizationJobRequest $request
     *
     * @return RunSynchronizationJobResponse
     */
    public function runSynchronizationJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->runSynchronizationJobWithOptions($request, $runtime);
    }

    /**
     * Configures the permissions of the Developer API feature of an Employee Identity and Access Management (EIAM) application.
     *
     * @param request - SetApplicationGrantScopeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetApplicationGrantScopeResponse
     *
     * @param SetApplicationGrantScopeRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return SetApplicationGrantScopeResponse
     */
    public function setApplicationGrantScopeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->grantScopes) {
            @$query['GrantScopes'] = $request->grantScopes;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetApplicationGrantScope',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetApplicationGrantScopeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Configures the permissions of the Developer API feature of an Employee Identity and Access Management (EIAM) application.
     *
     * @param request - SetApplicationGrantScopeRequest
     *
     * @returns SetApplicationGrantScopeResponse
     *
     * @param SetApplicationGrantScopeRequest $request
     *
     * @return SetApplicationGrantScopeResponse
     */
    public function setApplicationGrantScope($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setApplicationGrantScopeWithOptions($request, $runtime);
    }

    /**
     * Sets the account synchronization configuration for an EIAM application.
     *
     * @param request - SetApplicationProvisioningConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetApplicationProvisioningConfigResponse
     *
     * @param SetApplicationProvisioningConfigRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return SetApplicationProvisioningConfigResponse
     */
    public function setApplicationProvisioningConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->callbackProvisioningConfig) {
            @$query['CallbackProvisioningConfig'] = $request->callbackProvisioningConfig;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->networkAccessEndpointId) {
            @$query['NetworkAccessEndpointId'] = $request->networkAccessEndpointId;
        }

        if (null !== $request->provisionPassword) {
            @$query['ProvisionPassword'] = $request->provisionPassword;
        }

        if (null !== $request->provisionProtocolType) {
            @$query['ProvisionProtocolType'] = $request->provisionProtocolType;
        }

        if (null !== $request->scimProvisioningConfig) {
            @$query['ScimProvisioningConfig'] = $request->scimProvisioningConfig;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetApplicationProvisioningConfig',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetApplicationProvisioningConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets the account synchronization configuration for an EIAM application.
     *
     * @param request - SetApplicationProvisioningConfigRequest
     *
     * @returns SetApplicationProvisioningConfigResponse
     *
     * @param SetApplicationProvisioningConfigRequest $request
     *
     * @return SetApplicationProvisioningConfigResponse
     */
    public function setApplicationProvisioningConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setApplicationProvisioningConfigWithOptions($request, $runtime);
    }

    /**
     * Sets the account synchronization scope of applications in Identity as a Service (IDaaS) Employee IAM (EIAM). This scope is the same as the scope within which developers can call the DeveloperAPI to query and manage accounts.
     *
     * @param request - SetApplicationProvisioningScopeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetApplicationProvisioningScopeResponse
     *
     * @param SetApplicationProvisioningScopeRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return SetApplicationProvisioningScopeResponse
     */
    public function setApplicationProvisioningScopeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->groupIds) {
            @$query['GroupIds'] = $request->groupIds;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->organizationalUnitIds) {
            @$query['OrganizationalUnitIds'] = $request->organizationalUnitIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetApplicationProvisioningScope',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetApplicationProvisioningScopeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets the account synchronization scope of applications in Identity as a Service (IDaaS) Employee IAM (EIAM). This scope is the same as the scope within which developers can call the DeveloperAPI to query and manage accounts.
     *
     * @param request - SetApplicationProvisioningScopeRequest
     *
     * @returns SetApplicationProvisioningScopeResponse
     *
     * @param SetApplicationProvisioningScopeRequest $request
     *
     * @return SetApplicationProvisioningScopeResponse
     */
    public function setApplicationProvisioningScope($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setApplicationProvisioningScopeWithOptions($request, $runtime);
    }

    /**
     * Configures the primary organizational unit for application user synchronization.
     *
     * @param request - SetApplicationProvisioningUserPrimaryOrganizationalUnitRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetApplicationProvisioningUserPrimaryOrganizationalUnitResponse
     *
     * @param SetApplicationProvisioningUserPrimaryOrganizationalUnitRequest $request
     * @param RuntimeOptions                                                 $runtime
     *
     * @return SetApplicationProvisioningUserPrimaryOrganizationalUnitResponse
     */
    public function setApplicationProvisioningUserPrimaryOrganizationalUnitWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->userPrimaryOrganizationalUnitId) {
            @$query['UserPrimaryOrganizationalUnitId'] = $request->userPrimaryOrganizationalUnitId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetApplicationProvisioningUserPrimaryOrganizationalUnit',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetApplicationProvisioningUserPrimaryOrganizationalUnitResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Configures the primary organizational unit for application user synchronization.
     *
     * @param request - SetApplicationProvisioningUserPrimaryOrganizationalUnitRequest
     *
     * @returns SetApplicationProvisioningUserPrimaryOrganizationalUnitResponse
     *
     * @param SetApplicationProvisioningUserPrimaryOrganizationalUnitRequest $request
     *
     * @return SetApplicationProvisioningUserPrimaryOrganizationalUnitResponse
     */
    public function setApplicationProvisioningUserPrimaryOrganizationalUnit($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setApplicationProvisioningUserPrimaryOrganizationalUnitWithOptions($request, $runtime);
    }

    /**
     * Sets the unique identifier of the resource server. This field specifies the value of the aud (audience) claim in the payload of a JSON Web Token (JWT), which indicates the intended recipient or service of the JWT.
     *
     * @param request - SetApplicationResourceServerIdentifierRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetApplicationResourceServerIdentifierResponse
     *
     * @param SetApplicationResourceServerIdentifierRequest $request
     * @param RuntimeOptions                                $runtime
     *
     * @return SetApplicationResourceServerIdentifierResponse
     */
    public function setApplicationResourceServerIdentifierWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->resourceServerIdentifier) {
            @$query['ResourceServerIdentifier'] = $request->resourceServerIdentifier;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetApplicationResourceServerIdentifier',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetApplicationResourceServerIdentifierResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets the unique identifier of the resource server. This field specifies the value of the aud (audience) claim in the payload of a JSON Web Token (JWT), which indicates the intended recipient or service of the JWT.
     *
     * @param request - SetApplicationResourceServerIdentifierRequest
     *
     * @returns SetApplicationResourceServerIdentifierResponse
     *
     * @param SetApplicationResourceServerIdentifierRequest $request
     *
     * @return SetApplicationResourceServerIdentifierResponse
     */
    public function setApplicationResourceServerIdentifier($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setApplicationResourceServerIdentifierWithOptions($request, $runtime);
    }

    /**
     * Configures the single sign-on (SSO) configuration properties for an EIAM application.
     *
     * @remarks
     * In EIAM, application management supports adding applications with various single sign-on (SSO) logon protocols (SAML 2.0 and OIDC). However, an application can support only one SSO protocol, which cannot be changed after it is specified during creation. Specify the corresponding SSO configuration property parameters based on the SSO protocol type supported by the current application.
     *
     * @param request - SetApplicationSsoConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetApplicationSsoConfigResponse
     *
     * @param SetApplicationSsoConfigRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return SetApplicationSsoConfigResponse
     */
    public function setApplicationSsoConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->initLoginType) {
            @$query['InitLoginType'] = $request->initLoginType;
        }

        if (null !== $request->initLoginUrl) {
            @$query['InitLoginUrl'] = $request->initLoginUrl;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->oidcSsoConfig) {
            @$query['OidcSsoConfig'] = $request->oidcSsoConfig;
        }

        if (null !== $request->samlSsoConfig) {
            @$query['SamlSsoConfig'] = $request->samlSsoConfig;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetApplicationSsoConfig',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetApplicationSsoConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Configures the single sign-on (SSO) configuration properties for an EIAM application.
     *
     * @remarks
     * In EIAM, application management supports adding applications with various single sign-on (SSO) logon protocols (SAML 2.0 and OIDC). However, an application can support only one SSO protocol, which cannot be changed after it is specified during creation. Specify the corresponding SSO configuration property parameters based on the SSO protocol type supported by the current application.
     *
     * @param request - SetApplicationSsoConfigRequest
     *
     * @returns SetApplicationSsoConfigResponse
     *
     * @param SetApplicationSsoConfigRequest $request
     *
     * @return SetApplicationSsoConfigResponse
     */
    public function setApplicationSsoConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setApplicationSsoConfigWithOptions($request, $runtime);
    }

    /**
     * Sets the specified domain name of an EIAM instance as the default domain name.
     *
     * @param request - SetDefaultDomainRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetDefaultDomainResponse
     *
     * @param SetDefaultDomainRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return SetDefaultDomainResponse
     */
    public function setDefaultDomainWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->domainId) {
            @$query['DomainId'] = $request->domainId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetDefaultDomain',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetDefaultDomainResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets the specified domain name of an EIAM instance as the default domain name.
     *
     * @param request - SetDefaultDomainRequest
     *
     * @returns SetDefaultDomainResponse
     *
     * @param SetDefaultDomainRequest $request
     *
     * @return SetDefaultDomainResponse
     */
    public function setDefaultDomain($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setDefaultDomainWithOptions($request, $runtime);
    }

    /**
     * Configures the forgot password policy for EIAM.
     *
     * @param request - SetForgetPasswordConfigurationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetForgetPasswordConfigurationResponse
     *
     * @param SetForgetPasswordConfigurationRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return SetForgetPasswordConfigurationResponse
     */
    public function setForgetPasswordConfigurationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authenticationChannels) {
            @$query['AuthenticationChannels'] = $request->authenticationChannels;
        }

        if (null !== $request->forgetPasswordStatus) {
            @$query['ForgetPasswordStatus'] = $request->forgetPasswordStatus;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetForgetPasswordConfiguration',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetForgetPasswordConfigurationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Configures the forgot password policy for EIAM.
     *
     * @param request - SetForgetPasswordConfigurationRequest
     *
     * @returns SetForgetPasswordConfigurationResponse
     *
     * @param SetForgetPasswordConfigurationRequest $request
     *
     * @return SetForgetPasswordConfigurationResponse
     */
    public function setForgetPasswordConfiguration($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setForgetPasswordConfigurationWithOptions($request, $runtime);
    }

    /**
     * Modifies authentication information.
     *
     * @param request - SetIdentityProviderAuthnConfigurationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetIdentityProviderAuthnConfigurationResponse
     *
     * @param SetIdentityProviderAuthnConfigurationRequest $request
     * @param RuntimeOptions                               $runtime
     *
     * @return SetIdentityProviderAuthnConfigurationResponse
     */
    public function setIdentityProviderAuthnConfigurationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoCreateUserConfig) {
            @$query['AutoCreateUserConfig'] = $request->autoCreateUserConfig;
        }

        if (null !== $request->autoUpdateUserConfig) {
            @$query['AutoUpdateUserConfig'] = $request->autoUpdateUserConfig;
        }

        if (null !== $request->bindingConfig) {
            @$query['BindingConfig'] = $request->bindingConfig;
        }

        if (null !== $request->identityProviderId) {
            @$query['IdentityProviderId'] = $request->identityProviderId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->ldapAuthnConfig) {
            @$query['LdapAuthnConfig'] = $request->ldapAuthnConfig;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetIdentityProviderAuthnConfiguration',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetIdentityProviderAuthnConfigurationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies authentication information.
     *
     * @param request - SetIdentityProviderAuthnConfigurationRequest
     *
     * @returns SetIdentityProviderAuthnConfigurationResponse
     *
     * @param SetIdentityProviderAuthnConfigurationRequest $request
     *
     * @return SetIdentityProviderAuthnConfigurationResponse
     */
    public function setIdentityProviderAuthnConfiguration($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setIdentityProviderAuthnConfigurationWithOptions($request, $runtime);
    }

    /**
     * Modifies the inbound synchronization configuration of an Identity Provider (IdP).
     *
     * @param request - SetIdentityProviderUdPullConfigurationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetIdentityProviderUdPullConfigurationResponse
     *
     * @param SetIdentityProviderUdPullConfigurationRequest $request
     * @param RuntimeOptions                                $runtime
     *
     * @return SetIdentityProviderUdPullConfigurationResponse
     */
    public function setIdentityProviderUdPullConfigurationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupSyncStatus) {
            @$query['GroupSyncStatus'] = $request->groupSyncStatus;
        }

        if (null !== $request->identityProviderId) {
            @$query['IdentityProviderId'] = $request->identityProviderId;
        }

        if (null !== $request->incrementalCallbackStatus) {
            @$query['IncrementalCallbackStatus'] = $request->incrementalCallbackStatus;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->ldapUdPullConfig) {
            @$query['LdapUdPullConfig'] = $request->ldapUdPullConfig;
        }

        if (null !== $request->periodicSyncConfig) {
            @$query['PeriodicSyncConfig'] = $request->periodicSyncConfig;
        }

        if (null !== $request->periodicSyncStatus) {
            @$query['PeriodicSyncStatus'] = $request->periodicSyncStatus;
        }

        if (null !== $request->pullProtectedRule) {
            @$query['PullProtectedRule'] = $request->pullProtectedRule;
        }

        if (null !== $request->udSyncScopeConfig) {
            @$query['UdSyncScopeConfig'] = $request->udSyncScopeConfig;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetIdentityProviderUdPullConfiguration',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetIdentityProviderUdPullConfigurationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the inbound synchronization configuration of an Identity Provider (IdP).
     *
     * @param request - SetIdentityProviderUdPullConfigurationRequest
     *
     * @returns SetIdentityProviderUdPullConfigurationResponse
     *
     * @param SetIdentityProviderUdPullConfigurationRequest $request
     *
     * @return SetIdentityProviderUdPullConfigurationResponse
     */
    public function setIdentityProviderUdPullConfiguration($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setIdentityProviderUdPullConfigurationWithOptions($request, $runtime);
    }

    /**
     * Modifies the outbound synchronization configuration of an IdP.
     *
     * @param request - SetIdentityProviderUdPushConfigurationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetIdentityProviderUdPushConfigurationResponse
     *
     * @param SetIdentityProviderUdPushConfigurationRequest $request
     * @param RuntimeOptions                                $runtime
     *
     * @return SetIdentityProviderUdPushConfigurationResponse
     */
    public function setIdentityProviderUdPushConfigurationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->identityProviderId) {
            @$query['IdentityProviderId'] = $request->identityProviderId;
        }

        if (null !== $request->incrementalCallbackStatus) {
            @$query['IncrementalCallbackStatus'] = $request->incrementalCallbackStatus;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->ldapUdPushConfig) {
            @$query['LdapUdPushConfig'] = $request->ldapUdPushConfig;
        }

        if (null !== $request->periodicSyncConfig) {
            @$query['PeriodicSyncConfig'] = $request->periodicSyncConfig;
        }

        if (null !== $request->periodicSyncStatus) {
            @$query['PeriodicSyncStatus'] = $request->periodicSyncStatus;
        }

        if (null !== $request->udSyncScopeConfigs) {
            @$query['UdSyncScopeConfigs'] = $request->udSyncScopeConfigs;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetIdentityProviderUdPushConfiguration',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetIdentityProviderUdPushConfigurationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the outbound synchronization configuration of an IdP.
     *
     * @param request - SetIdentityProviderUdPushConfigurationRequest
     *
     * @returns SetIdentityProviderUdPushConfigurationResponse
     *
     * @param SetIdentityProviderUdPushConfigurationRequest $request
     *
     * @return SetIdentityProviderUdPushConfigurationResponse
     */
    public function setIdentityProviderUdPushConfiguration($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setIdentityProviderUdPushConfigurationWithOptions($request, $runtime);
    }

    /**
     * Configures the control elements of an instance.
     *
     * @param request - SetInstanceControlConfigurationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetInstanceControlConfigurationResponse
     *
     * @param SetInstanceControlConfigurationRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return SetInstanceControlConfigurationResponse
     */
    public function setInstanceControlConfigurationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->controlElements) {
            @$query['ControlElements'] = $request->controlElements;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetInstanceControlConfiguration',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetInstanceControlConfigurationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Configures the control elements of an instance.
     *
     * @param request - SetInstanceControlConfigurationRequest
     *
     * @returns SetInstanceControlConfigurationResponse
     *
     * @param SetInstanceControlConfigurationRequest $request
     *
     * @return SetInstanceControlConfigurationResponse
     */
    public function setInstanceControlConfiguration($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setInstanceControlConfigurationWithOptions($request, $runtime);
    }

    /**
     * Sets the language and time zone of an instance.
     *
     * @param request - SetInstanceGlobalizationConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetInstanceGlobalizationConfigResponse
     *
     * @param SetInstanceGlobalizationConfigRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return SetInstanceGlobalizationConfigResponse
     */
    public function setInstanceGlobalizationConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->language) {
            @$query['Language'] = $request->language;
        }

        if (null !== $request->timeZone) {
            @$query['TimeZone'] = $request->timeZone;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetInstanceGlobalizationConfig',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetInstanceGlobalizationConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets the language and time zone of an instance.
     *
     * @param request - SetInstanceGlobalizationConfigRequest
     *
     * @returns SetInstanceGlobalizationConfigResponse
     *
     * @param SetInstanceGlobalizationConfigRequest $request
     *
     * @return SetInstanceGlobalizationConfigResponse
     */
    public function setInstanceGlobalizationConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setInstanceGlobalizationConfigWithOptions($request, $runtime);
    }

    /**
     * Sets the post-logon redirect application for a brand.
     *
     * @param request - SetLoginRedirectApplicationForBrandRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetLoginRedirectApplicationForBrandResponse
     *
     * @param SetLoginRedirectApplicationForBrandRequest $request
     * @param RuntimeOptions                             $runtime
     *
     * @return SetLoginRedirectApplicationForBrandResponse
     */
    public function setLoginRedirectApplicationForBrandWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->brandId) {
            @$query['BrandId'] = $request->brandId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetLoginRedirectApplicationForBrand',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetLoginRedirectApplicationForBrandResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets the post-logon redirect application for a brand.
     *
     * @param request - SetLoginRedirectApplicationForBrandRequest
     *
     * @returns SetLoginRedirectApplicationForBrandResponse
     *
     * @param SetLoginRedirectApplicationForBrandRequest $request
     *
     * @return SetLoginRedirectApplicationForBrandResponse
     */
    public function setLoginRedirectApplicationForBrand($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setLoginRedirectApplicationForBrandWithOptions($request, $runtime);
    }

    /**
     * Sets the password complexity policy for a specified EIAM instance.
     *
     * @param request - SetPasswordComplexityConfigurationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetPasswordComplexityConfigurationResponse
     *
     * @param SetPasswordComplexityConfigurationRequest $request
     * @param RuntimeOptions                            $runtime
     *
     * @return SetPasswordComplexityConfigurationResponse
     */
    public function setPasswordComplexityConfigurationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->disabledWeakPasswordLogin) {
            @$query['DisabledWeakPasswordLogin'] = $request->disabledWeakPasswordLogin;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->passwordComplexityRules) {
            @$query['PasswordComplexityRules'] = $request->passwordComplexityRules;
        }

        if (null !== $request->passwordMinLength) {
            @$query['PasswordMinLength'] = $request->passwordMinLength;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetPasswordComplexityConfiguration',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetPasswordComplexityConfigurationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets the password complexity policy for a specified EIAM instance.
     *
     * @param request - SetPasswordComplexityConfigurationRequest
     *
     * @returns SetPasswordComplexityConfigurationResponse
     *
     * @param SetPasswordComplexityConfigurationRequest $request
     *
     * @return SetPasswordComplexityConfigurationResponse
     */
    public function setPasswordComplexityConfiguration($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setPasswordComplexityConfigurationWithOptions($request, $runtime);
    }

    /**
     * Sets the password expiration policy for a specified EIAM instance.
     *
     * @param request - SetPasswordExpirationConfigurationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetPasswordExpirationConfigurationResponse
     *
     * @param SetPasswordExpirationConfigurationRequest $request
     * @param RuntimeOptions                            $runtime
     *
     * @return SetPasswordExpirationConfigurationResponse
     */
    public function setPasswordExpirationConfigurationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->effectiveAuthenticationSourceIds) {
            @$query['EffectiveAuthenticationSourceIds'] = $request->effectiveAuthenticationSourceIds;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->passwordExpirationAction) {
            @$query['PasswordExpirationAction'] = $request->passwordExpirationAction;
        }

        if (null !== $request->passwordExpirationNotificationChannels) {
            @$query['PasswordExpirationNotificationChannels'] = $request->passwordExpirationNotificationChannels;
        }

        if (null !== $request->passwordExpirationNotificationDuration) {
            @$query['PasswordExpirationNotificationDuration'] = $request->passwordExpirationNotificationDuration;
        }

        if (null !== $request->passwordExpirationNotificationStatus) {
            @$query['PasswordExpirationNotificationStatus'] = $request->passwordExpirationNotificationStatus;
        }

        if (null !== $request->passwordExpirationStatus) {
            @$query['PasswordExpirationStatus'] = $request->passwordExpirationStatus;
        }

        if (null !== $request->passwordForcedUpdateDuration) {
            @$query['PasswordForcedUpdateDuration'] = $request->passwordForcedUpdateDuration;
        }

        if (null !== $request->passwordValidMaxDay) {
            @$query['PasswordValidMaxDay'] = $request->passwordValidMaxDay;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetPasswordExpirationConfiguration',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetPasswordExpirationConfigurationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets the password expiration policy for a specified EIAM instance.
     *
     * @param request - SetPasswordExpirationConfigurationRequest
     *
     * @returns SetPasswordExpirationConfigurationResponse
     *
     * @param SetPasswordExpirationConfigurationRequest $request
     *
     * @return SetPasswordExpirationConfigurationResponse
     */
    public function setPasswordExpirationConfiguration($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setPasswordExpirationConfigurationWithOptions($request, $runtime);
    }

    /**
     * Sets the password history policy for a specified EIAM instance.
     *
     * @param request - SetPasswordHistoryConfigurationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetPasswordHistoryConfigurationResponse
     *
     * @param SetPasswordHistoryConfigurationRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return SetPasswordHistoryConfigurationResponse
     */
    public function setPasswordHistoryConfigurationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->passwordHistoryMaxRetention) {
            @$query['PasswordHistoryMaxRetention'] = $request->passwordHistoryMaxRetention;
        }

        if (null !== $request->passwordHistoryStatus) {
            @$query['PasswordHistoryStatus'] = $request->passwordHistoryStatus;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetPasswordHistoryConfiguration',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetPasswordHistoryConfigurationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets the password history policy for a specified EIAM instance.
     *
     * @param request - SetPasswordHistoryConfigurationRequest
     *
     * @returns SetPasswordHistoryConfigurationResponse
     *
     * @param SetPasswordHistoryConfigurationRequest $request
     *
     * @return SetPasswordHistoryConfigurationResponse
     */
    public function setPasswordHistoryConfiguration($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setPasswordHistoryConfigurationWithOptions($request, $runtime);
    }

    /**
     * Sets the password initialization policy for a specified EIAM instance.
     *
     * @param request - SetPasswordInitializationConfigurationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetPasswordInitializationConfigurationResponse
     *
     * @param SetPasswordInitializationConfigurationRequest $request
     * @param RuntimeOptions                                $runtime
     *
     * @return SetPasswordInitializationConfigurationResponse
     */
    public function setPasswordInitializationConfigurationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->passwordForcedUpdateStatus) {
            @$query['PasswordForcedUpdateStatus'] = $request->passwordForcedUpdateStatus;
        }

        if (null !== $request->passwordInitializationNotificationChannels) {
            @$query['PasswordInitializationNotificationChannels'] = $request->passwordInitializationNotificationChannels;
        }

        if (null !== $request->passwordInitializationStatus) {
            @$query['PasswordInitializationStatus'] = $request->passwordInitializationStatus;
        }

        if (null !== $request->passwordInitializationType) {
            @$query['PasswordInitializationType'] = $request->passwordInitializationType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetPasswordInitializationConfiguration',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetPasswordInitializationConfigurationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets the password initialization policy for a specified EIAM instance.
     *
     * @param request - SetPasswordInitializationConfigurationRequest
     *
     * @returns SetPasswordInitializationConfigurationResponse
     *
     * @param SetPasswordInitializationConfigurationRequest $request
     *
     * @return SetPasswordInitializationConfigurationResponse
     */
    public function setPasswordInitializationConfiguration($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setPasswordInitializationConfigurationWithOptions($request, $runtime);
    }

    /**
     * Sets the specified application ClientPublicKey as preferred.
     *
     * @param request - SetPrimaryClientPublicKeyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetPrimaryClientPublicKeyResponse
     *
     * @param SetPrimaryClientPublicKeyRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return SetPrimaryClientPublicKeyResponse
     */
    public function setPrimaryClientPublicKeyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->clientPublicKeyId) {
            @$query['ClientPublicKeyId'] = $request->clientPublicKeyId;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetPrimaryClientPublicKey',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetPrimaryClientPublicKeyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets the specified application ClientPublicKey as preferred.
     *
     * @param request - SetPrimaryClientPublicKeyRequest
     *
     * @returns SetPrimaryClientPublicKeyResponse
     *
     * @param SetPrimaryClientPublicKeyRequest $request
     *
     * @return SetPrimaryClientPublicKeyResponse
     */
    public function setPrimaryClientPublicKey($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setPrimaryClientPublicKeyWithOptions($request, $runtime);
    }

    /**
     * Updates the primary organizational unit to which an Identity as a Service (IDaaS) Employee Identity and Access Management (EIAM) account belongs. This account will be removed from the previous primary organizational unit and added to the new primary organization.
     *
     * @param request - SetUserPrimaryOrganizationalUnitRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetUserPrimaryOrganizationalUnitResponse
     *
     * @param SetUserPrimaryOrganizationalUnitRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return SetUserPrimaryOrganizationalUnitResponse
     */
    public function setUserPrimaryOrganizationalUnitWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->organizationalUnitId) {
            @$query['OrganizationalUnitId'] = $request->organizationalUnitId;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetUserPrimaryOrganizationalUnit',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetUserPrimaryOrganizationalUnitResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the primary organizational unit to which an Identity as a Service (IDaaS) Employee Identity and Access Management (EIAM) account belongs. This account will be removed from the previous primary organizational unit and added to the new primary organization.
     *
     * @param request - SetUserPrimaryOrganizationalUnitRequest
     *
     * @returns SetUserPrimaryOrganizationalUnitResponse
     *
     * @param SetUserPrimaryOrganizationalUnitRequest $request
     *
     * @return SetUserPrimaryOrganizationalUnitResponse
     */
    public function setUserPrimaryOrganizationalUnit($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setUserPrimaryOrganizationalUnitWithOptions($request, $runtime);
    }

    /**
     * Configures WebAuthn settings.
     *
     * @param request - SetWebAuthnConfigurationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetWebAuthnConfigurationResponse
     *
     * @param SetWebAuthnConfigurationRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return SetWebAuthnConfigurationResponse
     */
    public function setWebAuthnConfigurationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->aaguids) {
            @$query['Aaguids'] = $request->aaguids;
        }

        if (null !== $request->enableAaguidVerification) {
            @$query['EnableAaguidVerification'] = $request->enableAaguidVerification;
        }

        if (null !== $request->enableMetadataServiceVerification) {
            @$query['EnableMetadataServiceVerification'] = $request->enableMetadataServiceVerification;
        }

        if (null !== $request->enableUserSelfRegistration) {
            @$query['EnableUserSelfRegistration'] = $request->enableUserSelfRegistration;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetWebAuthnConfiguration',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetWebAuthnConfigurationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Configures WebAuthn settings.
     *
     * @param request - SetWebAuthnConfigurationRequest
     *
     * @returns SetWebAuthnConfigurationResponse
     *
     * @param SetWebAuthnConfigurationRequest $request
     *
     * @return SetWebAuthnConfigurationResponse
     */
    public function setWebAuthnConfiguration($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setWebAuthnConfigurationWithOptions($request, $runtime);
    }

    /**
     * Unbinds the TOTP of a specified user.
     *
     * @param request - UnbindTotpAuthenticatorRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UnbindTotpAuthenticatorResponse
     *
     * @param UnbindTotpAuthenticatorRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return UnbindTotpAuthenticatorResponse
     */
    public function unbindTotpAuthenticatorWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->totpAuthenticatorId) {
            @$query['TotpAuthenticatorId'] = $request->totpAuthenticatorId;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UnbindTotpAuthenticator',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UnbindTotpAuthenticatorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Unbinds the TOTP of a specified user.
     *
     * @param request - UnbindTotpAuthenticatorRequest
     *
     * @returns UnbindTotpAuthenticatorResponse
     *
     * @param UnbindTotpAuthenticatorRequest $request
     *
     * @return UnbindTotpAuthenticatorResponse
     */
    public function unbindTotpAuthenticator($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->unbindTotpAuthenticatorWithOptions($request, $runtime);
    }

    /**
     * Disassociates a third-party logon account.
     *
     * @param request - UnbindUserAuthnSourceMappingRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UnbindUserAuthnSourceMappingResponse
     *
     * @param UnbindUserAuthnSourceMappingRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return UnbindUserAuthnSourceMappingResponse
     */
    public function unbindUserAuthnSourceMappingWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->identityProviderId) {
            @$query['IdentityProviderId'] = $request->identityProviderId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->userExternalId) {
            @$query['UserExternalId'] = $request->userExternalId;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UnbindUserAuthnSourceMapping',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UnbindUserAuthnSourceMappingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disassociates a third-party logon account.
     *
     * @param request - UnbindUserAuthnSourceMappingRequest
     *
     * @returns UnbindUserAuthnSourceMappingResponse
     *
     * @param UnbindUserAuthnSourceMappingRequest $request
     *
     * @return UnbindUserAuthnSourceMappingResponse
     */
    public function unbindUserAuthnSourceMapping($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->unbindUserAuthnSourceMappingWithOptions($request, $runtime);
    }

    /**
     * Unlocks a locked EIAM account.
     *
     * @param request - UnlockUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UnlockUserResponse
     *
     * @param UnlockUserRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return UnlockUserResponse
     */
    public function unlockUserWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UnlockUser',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UnlockUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Unlocks a locked EIAM account.
     *
     * @param request - UnlockUserRequest
     *
     * @returns UnlockUserResponse
     *
     * @param UnlockUserRequest $request
     *
     * @return UnlockUserResponse
     */
    public function unlockUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->unlockUserWithOptions($request, $runtime);
    }

    /**
     * Updates the advanced configurations of an application.
     *
     * @param request - UpdateApplicationAdvancedConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateApplicationAdvancedConfigResponse
     *
     * @param UpdateApplicationAdvancedConfigRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return UpdateApplicationAdvancedConfigResponse
     */
    public function updateApplicationAdvancedConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->scimServerAdvancedConfig) {
            @$query['ScimServerAdvancedConfig'] = $request->scimServerAdvancedConfig;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateApplicationAdvancedConfig',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateApplicationAdvancedConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the advanced configurations of an application.
     *
     * @param request - UpdateApplicationAdvancedConfigRequest
     *
     * @returns UpdateApplicationAdvancedConfigResponse
     *
     * @param UpdateApplicationAdvancedConfigRequest $request
     *
     * @return UpdateApplicationAdvancedConfigResponse
     */
    public function updateApplicationAdvancedConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateApplicationAdvancedConfigWithOptions($request, $runtime);
    }

    /**
     * Updates the access authorization type of a specified EIAM application.
     *
     * @param request - UpdateApplicationAuthorizationTypeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateApplicationAuthorizationTypeResponse
     *
     * @param UpdateApplicationAuthorizationTypeRequest $request
     * @param RuntimeOptions                            $runtime
     *
     * @return UpdateApplicationAuthorizationTypeResponse
     */
    public function updateApplicationAuthorizationTypeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->authorizationType) {
            @$query['AuthorizationType'] = $request->authorizationType;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateApplicationAuthorizationType',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateApplicationAuthorizationTypeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the access authorization type of a specified EIAM application.
     *
     * @param request - UpdateApplicationAuthorizationTypeRequest
     *
     * @returns UpdateApplicationAuthorizationTypeResponse
     *
     * @param UpdateApplicationAuthorizationTypeRequest $request
     *
     * @return UpdateApplicationAuthorizationTypeResponse
     */
    public function updateApplicationAuthorizationType($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateApplicationAuthorizationTypeWithOptions($request, $runtime);
    }

    /**
     * Updates the expiration time of a specified client secret for an application.
     *
     * @param request - UpdateApplicationClientSecretExpirationTimeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateApplicationClientSecretExpirationTimeResponse
     *
     * @param UpdateApplicationClientSecretExpirationTimeRequest $request
     * @param RuntimeOptions                                     $runtime
     *
     * @return UpdateApplicationClientSecretExpirationTimeResponse
     */
    public function updateApplicationClientSecretExpirationTimeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->expirationTime) {
            @$query['ExpirationTime'] = $request->expirationTime;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->secretId) {
            @$query['SecretId'] = $request->secretId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateApplicationClientSecretExpirationTime',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateApplicationClientSecretExpirationTimeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the expiration time of a specified client secret for an application.
     *
     * @param request - UpdateApplicationClientSecretExpirationTimeRequest
     *
     * @returns UpdateApplicationClientSecretExpirationTimeResponse
     *
     * @param UpdateApplicationClientSecretExpirationTimeRequest $request
     *
     * @return UpdateApplicationClientSecretExpirationTimeResponse
     */
    public function updateApplicationClientSecretExpirationTime($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateApplicationClientSecretExpirationTimeWithOptions($request, $runtime);
    }

    /**
     * Updates the description of an EIAM application.
     *
     * @param request - UpdateApplicationDescriptionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateApplicationDescriptionResponse
     *
     * @param UpdateApplicationDescriptionRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return UpdateApplicationDescriptionResponse
     */
    public function updateApplicationDescriptionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateApplicationDescription',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateApplicationDescriptionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the description of an EIAM application.
     *
     * @param request - UpdateApplicationDescriptionRequest
     *
     * @returns UpdateApplicationDescriptionResponse
     *
     * @param UpdateApplicationDescriptionRequest $request
     *
     * @return UpdateApplicationDescriptionResponse
     */
    public function updateApplicationDescription($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateApplicationDescriptionWithOptions($request, $runtime);
    }

    /**
     * Updates an application federated credential.
     *
     * @param request - UpdateApplicationFederatedCredentialRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateApplicationFederatedCredentialResponse
     *
     * @param UpdateApplicationFederatedCredentialRequest $request
     * @param RuntimeOptions                              $runtime
     *
     * @return UpdateApplicationFederatedCredentialResponse
     */
    public function updateApplicationFederatedCredentialWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationFederatedCredentialId) {
            @$query['ApplicationFederatedCredentialId'] = $request->applicationFederatedCredentialId;
        }

        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->attributeMappings) {
            @$query['AttributeMappings'] = $request->attributeMappings;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->oidcVerificationConfig) {
            @$query['OidcVerificationConfig'] = $request->oidcVerificationConfig;
        }

        if (null !== $request->pkcs7VerificationConfig) {
            @$query['Pkcs7VerificationConfig'] = $request->pkcs7VerificationConfig;
        }

        if (null !== $request->verificationCondition) {
            @$query['VerificationCondition'] = $request->verificationCondition;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateApplicationFederatedCredential',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateApplicationFederatedCredentialResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates an application federated credential.
     *
     * @param request - UpdateApplicationFederatedCredentialRequest
     *
     * @returns UpdateApplicationFederatedCredentialResponse
     *
     * @param UpdateApplicationFederatedCredentialRequest $request
     *
     * @return UpdateApplicationFederatedCredentialResponse
     */
    public function updateApplicationFederatedCredential($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateApplicationFederatedCredentialWithOptions($request, $runtime);
    }

    /**
     * Updates the description of an application federated credential.
     *
     * @param request - UpdateApplicationFederatedCredentialDescriptionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateApplicationFederatedCredentialDescriptionResponse
     *
     * @param UpdateApplicationFederatedCredentialDescriptionRequest $request
     * @param RuntimeOptions                                         $runtime
     *
     * @return UpdateApplicationFederatedCredentialDescriptionResponse
     */
    public function updateApplicationFederatedCredentialDescriptionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationFederatedCredentialId) {
            @$query['ApplicationFederatedCredentialId'] = $request->applicationFederatedCredentialId;
        }

        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateApplicationFederatedCredentialDescription',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateApplicationFederatedCredentialDescriptionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the description of an application federated credential.
     *
     * @param request - UpdateApplicationFederatedCredentialDescriptionRequest
     *
     * @returns UpdateApplicationFederatedCredentialDescriptionResponse
     *
     * @param UpdateApplicationFederatedCredentialDescriptionRequest $request
     *
     * @return UpdateApplicationFederatedCredentialDescriptionResponse
     */
    public function updateApplicationFederatedCredentialDescription($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateApplicationFederatedCredentialDescriptionWithOptions($request, $runtime);
    }

    /**
     * Updates the basic information of an application.
     *
     * @param request - UpdateApplicationInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateApplicationInfoResponse
     *
     * @param UpdateApplicationInfoRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return UpdateApplicationInfoResponse
     */
    public function updateApplicationInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->applicationName) {
            @$query['ApplicationName'] = $request->applicationName;
        }

        if (null !== $request->applicationOwner) {
            @$query['ApplicationOwner'] = $request->applicationOwner;
        }

        if (null !== $request->applicationVisibility) {
            @$query['ApplicationVisibility'] = $request->applicationVisibility;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->customFields) {
            @$query['CustomFields'] = $request->customFields;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->logoUrl) {
            @$query['LogoUrl'] = $request->logoUrl;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateApplicationInfo',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateApplicationInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the basic information of an application.
     *
     * @param request - UpdateApplicationInfoRequest
     *
     * @returns UpdateApplicationInfoResponse
     *
     * @param UpdateApplicationInfoRequest $request
     *
     * @return UpdateApplicationInfoResponse
     */
    public function updateApplicationInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateApplicationInfoWithOptions($request, $runtime);
    }

    /**
     * Modifies an application role.
     *
     * @param request - UpdateApplicationRoleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateApplicationRoleResponse
     *
     * @param UpdateApplicationRoleRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return UpdateApplicationRoleResponse
     */
    public function updateApplicationRoleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->applicationRoleId) {
            @$query['ApplicationRoleId'] = $request->applicationRoleId;
        }

        if (null !== $request->applicationRoleName) {
            @$query['ApplicationRoleName'] = $request->applicationRoleName;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateApplicationRole',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateApplicationRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies an application role.
     *
     * @param request - UpdateApplicationRoleRequest
     *
     * @returns UpdateApplicationRoleResponse
     *
     * @param UpdateApplicationRoleRequest $request
     *
     * @return UpdateApplicationRoleResponse
     */
    public function updateApplicationRole($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateApplicationRoleWithOptions($request, $runtime);
    }

    /**
     * Modifies the description of an application role.
     *
     * @param request - UpdateApplicationRoleDescriptionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateApplicationRoleDescriptionResponse
     *
     * @param UpdateApplicationRoleDescriptionRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return UpdateApplicationRoleDescriptionResponse
     */
    public function updateApplicationRoleDescriptionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->applicationRoleId) {
            @$query['ApplicationRoleId'] = $request->applicationRoleId;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateApplicationRoleDescription',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateApplicationRoleDescriptionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the description of an application role.
     *
     * @param request - UpdateApplicationRoleDescriptionRequest
     *
     * @returns UpdateApplicationRoleDescriptionResponse
     *
     * @param UpdateApplicationRoleDescriptionRequest $request
     *
     * @return UpdateApplicationRoleDescriptionResponse
     */
    public function updateApplicationRoleDescription($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateApplicationRoleDescriptionWithOptions($request, $runtime);
    }

    /**
     * Updates the single sign-on (SSO) parameters of a template application.
     *
     * @remarks
     * Updates the single sign-on (SSO) parameters of an application template created in the marketplace.
     *
     * @param request - UpdateApplicationSsoFormParamsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateApplicationSsoFormParamsResponse
     *
     * @param UpdateApplicationSsoFormParamsRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return UpdateApplicationSsoFormParamsResponse
     */
    public function updateApplicationSsoFormParamsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->applicationTemplateParams) {
            @$query['ApplicationTemplateParams'] = $request->applicationTemplateParams;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateApplicationSsoFormParams',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateApplicationSsoFormParamsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the single sign-on (SSO) parameters of a template application.
     *
     * @remarks
     * Updates the single sign-on (SSO) parameters of an application template created in the marketplace.
     *
     * @param request - UpdateApplicationSsoFormParamsRequest
     *
     * @returns UpdateApplicationSsoFormParamsResponse
     *
     * @param UpdateApplicationSsoFormParamsRequest $request
     *
     * @return UpdateApplicationSsoFormParamsResponse
     */
    public function updateApplicationSsoFormParams($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateApplicationSsoFormParamsWithOptions($request, $runtime);
    }

    /**
     * Updates the expiration time of an application token.
     *
     * @param request - UpdateApplicationTokenExpirationTimeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateApplicationTokenExpirationTimeResponse
     *
     * @param UpdateApplicationTokenExpirationTimeRequest $request
     * @param RuntimeOptions                              $runtime
     *
     * @return UpdateApplicationTokenExpirationTimeResponse
     */
    public function updateApplicationTokenExpirationTimeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->applicationTokenId) {
            @$query['ApplicationTokenId'] = $request->applicationTokenId;
        }

        if (null !== $request->expirationTime) {
            @$query['ExpirationTime'] = $request->expirationTime;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateApplicationTokenExpirationTime',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateApplicationTokenExpirationTimeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the expiration time of an application token.
     *
     * @param request - UpdateApplicationTokenExpirationTimeRequest
     *
     * @returns UpdateApplicationTokenExpirationTimeResponse
     *
     * @param UpdateApplicationTokenExpirationTimeRequest $request
     *
     * @return UpdateApplicationTokenExpirationTimeResponse
     */
    public function updateApplicationTokenExpirationTime($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateApplicationTokenExpirationTimeWithOptions($request, $runtime);
    }

    /**
     * Updates the basic information of an authorization rule.
     *
     * @param request - UpdateAuthorizationRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAuthorizationRuleResponse
     *
     * @param UpdateAuthorizationRuleRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return UpdateAuthorizationRuleResponse
     */
    public function updateAuthorizationRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authorizationResourceScope) {
            @$query['AuthorizationResourceScope'] = $request->authorizationResourceScope;
        }

        if (null !== $request->authorizationRuleId) {
            @$query['AuthorizationRuleId'] = $request->authorizationRuleId;
        }

        if (null !== $request->authorizationRuleName) {
            @$query['AuthorizationRuleName'] = $request->authorizationRuleName;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateAuthorizationRule',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateAuthorizationRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the basic information of an authorization rule.
     *
     * @param request - UpdateAuthorizationRuleRequest
     *
     * @returns UpdateAuthorizationRuleResponse
     *
     * @param UpdateAuthorizationRuleRequest $request
     *
     * @return UpdateAuthorizationRuleResponse
     */
    public function updateAuthorizationRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateAuthorizationRuleWithOptions($request, $runtime);
    }

    /**
     * Updates the relationship attributes between an authorization rule and an application.
     *
     * @param request - UpdateAuthorizationRuleApplicationAttachmentRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAuthorizationRuleApplicationAttachmentResponse
     *
     * @param UpdateAuthorizationRuleApplicationAttachmentRequest $request
     * @param RuntimeOptions                                      $runtime
     *
     * @return UpdateAuthorizationRuleApplicationAttachmentResponse
     */
    public function updateAuthorizationRuleApplicationAttachmentWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->authorizationRuleId) {
            @$query['AuthorizationRuleId'] = $request->authorizationRuleId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->validityPeriod) {
            @$query['ValidityPeriod'] = $request->validityPeriod;
        }

        if (null !== $request->validityType) {
            @$query['ValidityType'] = $request->validityType;
        }

        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateAuthorizationRuleApplicationAttachment',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateAuthorizationRuleApplicationAttachmentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the relationship attributes between an authorization rule and an application.
     *
     * @param request - UpdateAuthorizationRuleApplicationAttachmentRequest
     *
     * @returns UpdateAuthorizationRuleApplicationAttachmentResponse
     *
     * @param UpdateAuthorizationRuleApplicationAttachmentRequest $request
     *
     * @return UpdateAuthorizationRuleApplicationAttachmentResponse
     */
    public function updateAuthorizationRuleApplicationAttachment($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateAuthorizationRuleApplicationAttachmentWithOptions($request, $runtime);
    }

    /**
     * Updates the description of an authorization rule.
     *
     * @param request - UpdateAuthorizationRuleDescriptionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAuthorizationRuleDescriptionResponse
     *
     * @param UpdateAuthorizationRuleDescriptionRequest $request
     * @param RuntimeOptions                            $runtime
     *
     * @return UpdateAuthorizationRuleDescriptionResponse
     */
    public function updateAuthorizationRuleDescriptionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authorizationRuleId) {
            @$query['AuthorizationRuleId'] = $request->authorizationRuleId;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateAuthorizationRuleDescription',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateAuthorizationRuleDescriptionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the description of an authorization rule.
     *
     * @param request - UpdateAuthorizationRuleDescriptionRequest
     *
     * @returns UpdateAuthorizationRuleDescriptionResponse
     *
     * @param UpdateAuthorizationRuleDescriptionRequest $request
     *
     * @return UpdateAuthorizationRuleDescriptionResponse
     */
    public function updateAuthorizationRuleDescription($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateAuthorizationRuleDescriptionWithOptions($request, $runtime);
    }

    /**
     * Updates the relationship properties between an authorization rule and a group.
     *
     * @param request - UpdateAuthorizationRuleGroupAttachmentRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAuthorizationRuleGroupAttachmentResponse
     *
     * @param UpdateAuthorizationRuleGroupAttachmentRequest $request
     * @param RuntimeOptions                                $runtime
     *
     * @return UpdateAuthorizationRuleGroupAttachmentResponse
     */
    public function updateAuthorizationRuleGroupAttachmentWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authorizationRuleId) {
            @$query['AuthorizationRuleId'] = $request->authorizationRuleId;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->validityPeriod) {
            @$query['ValidityPeriod'] = $request->validityPeriod;
        }

        if (null !== $request->validityType) {
            @$query['ValidityType'] = $request->validityType;
        }

        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateAuthorizationRuleGroupAttachment',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateAuthorizationRuleGroupAttachmentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the relationship properties between an authorization rule and a group.
     *
     * @param request - UpdateAuthorizationRuleGroupAttachmentRequest
     *
     * @returns UpdateAuthorizationRuleGroupAttachmentResponse
     *
     * @param UpdateAuthorizationRuleGroupAttachmentRequest $request
     *
     * @return UpdateAuthorizationRuleGroupAttachmentResponse
     */
    public function updateAuthorizationRuleGroupAttachment($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateAuthorizationRuleGroupAttachmentWithOptions($request, $runtime);
    }

    /**
     * Updates the relationship attributes between an authorization rule and an account.
     *
     * @param request - UpdateAuthorizationRuleUserAttachmentRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAuthorizationRuleUserAttachmentResponse
     *
     * @param UpdateAuthorizationRuleUserAttachmentRequest $request
     * @param RuntimeOptions                               $runtime
     *
     * @return UpdateAuthorizationRuleUserAttachmentResponse
     */
    public function updateAuthorizationRuleUserAttachmentWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authorizationRuleId) {
            @$query['AuthorizationRuleId'] = $request->authorizationRuleId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        if (null !== $request->validityPeriod) {
            @$query['ValidityPeriod'] = $request->validityPeriod;
        }

        if (null !== $request->validityType) {
            @$query['ValidityType'] = $request->validityType;
        }

        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateAuthorizationRuleUserAttachment',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateAuthorizationRuleUserAttachmentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the relationship attributes between an authorization rule and an account.
     *
     * @param request - UpdateAuthorizationRuleUserAttachmentRequest
     *
     * @returns UpdateAuthorizationRuleUserAttachmentResponse
     *
     * @param UpdateAuthorizationRuleUserAttachmentRequest $request
     *
     * @return UpdateAuthorizationRuleUserAttachmentResponse
     */
    public function updateAuthorizationRuleUserAttachment($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateAuthorizationRuleUserAttachmentWithOptions($request, $runtime);
    }

    /**
     * Updates the authorization server configuration.
     *
     * @param request - UpdateAuthorizationServerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAuthorizationServerResponse
     *
     * @param UpdateAuthorizationServerRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return UpdateAuthorizationServerResponse
     */
    public function updateAuthorizationServerWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authorizationServerId) {
            @$query['AuthorizationServerId'] = $request->authorizationServerId;
        }

        if (null !== $request->authorizationServerName) {
            @$query['AuthorizationServerName'] = $request->authorizationServerName;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->issuerDomain) {
            @$query['IssuerDomain'] = $request->issuerDomain;
        }

        if (null !== $request->issuerMode) {
            @$query['IssuerMode'] = $request->issuerMode;
        }

        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateAuthorizationServer',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateAuthorizationServerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the authorization server configuration.
     *
     * @param request - UpdateAuthorizationServerRequest
     *
     * @returns UpdateAuthorizationServerResponse
     *
     * @param UpdateAuthorizationServerRequest $request
     *
     * @return UpdateAuthorizationServerResponse
     */
    public function updateAuthorizationServer($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateAuthorizationServerWithOptions($request, $runtime);
    }

    /**
     * Update the description of an authorization server.
     *
     * @param request - UpdateAuthorizationServerDescriptionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAuthorizationServerDescriptionResponse
     *
     * @param UpdateAuthorizationServerDescriptionRequest $request
     * @param RuntimeOptions                              $runtime
     *
     * @return UpdateAuthorizationServerDescriptionResponse
     */
    public function updateAuthorizationServerDescriptionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authorizationServerId) {
            @$query['AuthorizationServerId'] = $request->authorizationServerId;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateAuthorizationServerDescription',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateAuthorizationServerDescriptionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Update the description of an authorization server.
     *
     * @param request - UpdateAuthorizationServerDescriptionRequest
     *
     * @returns UpdateAuthorizationServerDescriptionResponse
     *
     * @param UpdateAuthorizationServerDescriptionRequest $request
     *
     * @return UpdateAuthorizationServerDescriptionResponse
     */
    public function updateAuthorizationServerDescription($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateAuthorizationServerDescriptionWithOptions($request, $runtime);
    }

    /**
     * Updates a brand.
     *
     * @param request - UpdateBrandRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateBrandResponse
     *
     * @param UpdateBrandRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return UpdateBrandResponse
     */
    public function updateBrandWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->brandId) {
            @$query['BrandId'] = $request->brandId;
        }

        if (null !== $request->brandName) {
            @$query['BrandName'] = $request->brandName;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateBrand',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateBrandResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a brand.
     *
     * @param request - UpdateBrandRequest
     *
     * @returns UpdateBrandResponse
     *
     * @param UpdateBrandRequest $request
     *
     * @return UpdateBrandResponse
     */
    public function updateBrand($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateBrandWithOptions($request, $runtime);
    }

    /**
     * Updates the basic information of a cloud account.
     *
     * @param request - UpdateCloudAccountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateCloudAccountResponse
     *
     * @param UpdateCloudAccountRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return UpdateCloudAccountResponse
     */
    public function updateCloudAccountWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->cloudAccountId) {
            @$query['CloudAccountId'] = $request->cloudAccountId;
        }

        if (null !== $request->cloudAccountName) {
            @$query['CloudAccountName'] = $request->cloudAccountName;
        }

        if (null !== $request->cloudAccountOwner) {
            @$query['CloudAccountOwner'] = $request->cloudAccountOwner;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateCloudAccount',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateCloudAccountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the basic information of a cloud account.
     *
     * @param request - UpdateCloudAccountRequest
     *
     * @returns UpdateCloudAccountResponse
     *
     * @param UpdateCloudAccountRequest $request
     *
     * @return UpdateCloudAccountResponse
     */
    public function updateCloudAccount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateCloudAccountWithOptions($request, $runtime);
    }

    /**
     * Updates the description of a cloud account.
     *
     * @param request - UpdateCloudAccountDescriptionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateCloudAccountDescriptionResponse
     *
     * @param UpdateCloudAccountDescriptionRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return UpdateCloudAccountDescriptionResponse
     */
    public function updateCloudAccountDescriptionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->cloudAccountId) {
            @$query['CloudAccountId'] = $request->cloudAccountId;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateCloudAccountDescription',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateCloudAccountDescriptionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the description of a cloud account.
     *
     * @param request - UpdateCloudAccountDescriptionRequest
     *
     * @returns UpdateCloudAccountDescriptionResponse
     *
     * @param UpdateCloudAccountDescriptionRequest $request
     *
     * @return UpdateCloudAccountDescriptionResponse
     */
    public function updateCloudAccountDescription($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateCloudAccountDescriptionWithOptions($request, $runtime);
    }

    /**
     * Updates the description of a cloud role.
     *
     * @param request - UpdateCloudAccountRoleDescriptionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateCloudAccountRoleDescriptionResponse
     *
     * @param UpdateCloudAccountRoleDescriptionRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return UpdateCloudAccountRoleDescriptionResponse
     */
    public function updateCloudAccountRoleDescriptionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->cloudAccountId) {
            @$query['CloudAccountId'] = $request->cloudAccountId;
        }

        if (null !== $request->cloudAccountRoleId) {
            @$query['CloudAccountRoleId'] = $request->cloudAccountRoleId;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateCloudAccountRoleDescription',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateCloudAccountRoleDescriptionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the description of a cloud role.
     *
     * @param request - UpdateCloudAccountRoleDescriptionRequest
     *
     * @returns UpdateCloudAccountRoleDescriptionResponse
     *
     * @param UpdateCloudAccountRoleDescriptionRequest $request
     *
     * @return UpdateCloudAccountRoleDescriptionResponse
     */
    public function updateCloudAccountRoleDescription($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateCloudAccountRoleDescriptionWithOptions($request, $runtime);
    }

    /**
     * Updates a permission template.
     *
     * @remarks
     * Retrieves the list of application templates.
     *
     * @param request - UpdateCloudPermissionTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateCloudPermissionTemplateResponse
     *
     * @param UpdateCloudPermissionTemplateRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return UpdateCloudPermissionTemplateResponse
     */
    public function updateCloudPermissionTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->allowRequest) {
            @$query['AllowRequest'] = $request->allowRequest;
        }

        if (null !== $request->applicableScope) {
            @$query['ApplicableScope'] = $request->applicableScope;
        }

        if (null !== $request->approvalExemptStatus) {
            @$query['ApprovalExemptStatus'] = $request->approvalExemptStatus;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->cloudAccountId) {
            @$query['CloudAccountId'] = $request->cloudAccountId;
        }

        if (null !== $request->cloudAccountResources) {
            @$query['CloudAccountResources'] = $request->cloudAccountResources;
        }

        if (null !== $request->cloudPermissionTemplateId) {
            @$query['CloudPermissionTemplateId'] = $request->cloudPermissionTemplateId;
        }

        if (null !== $request->cloudPermissionTemplateName) {
            @$query['CloudPermissionTemplateName'] = $request->cloudPermissionTemplateName;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->roleMaxSessionDurationSeconds) {
            @$query['RoleMaxSessionDurationSeconds'] = $request->roleMaxSessionDurationSeconds;
        }

        if (null !== $request->stsTokenDefaultDurationSeconds) {
            @$query['StsTokenDefaultDurationSeconds'] = $request->stsTokenDefaultDurationSeconds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateCloudPermissionTemplate',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateCloudPermissionTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a permission template.
     *
     * @remarks
     * Retrieves the list of application templates.
     *
     * @param request - UpdateCloudPermissionTemplateRequest
     *
     * @returns UpdateCloudPermissionTemplateResponse
     *
     * @param UpdateCloudPermissionTemplateRequest $request
     *
     * @return UpdateCloudPermissionTemplateResponse
     */
    public function updateCloudPermissionTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateCloudPermissionTemplateWithOptions($request, $runtime);
    }

    /**
     * Updates a conditional access policy.
     *
     * @remarks
     * Updates a conditional access policy.
     *
     * @param request - UpdateConditionalAccessPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateConditionalAccessPolicyResponse
     *
     * @param UpdateConditionalAccessPolicyRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return UpdateConditionalAccessPolicyResponse
     */
    public function updateConditionalAccessPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->conditionalAccessPolicyId) {
            @$query['ConditionalAccessPolicyId'] = $request->conditionalAccessPolicyId;
        }

        if (null !== $request->conditionalAccessPolicyName) {
            @$query['ConditionalAccessPolicyName'] = $request->conditionalAccessPolicyName;
        }

        if (null !== $request->conditionsConfig) {
            @$query['ConditionsConfig'] = $request->conditionsConfig;
        }

        if (null !== $request->decisionConfig) {
            @$query['DecisionConfig'] = $request->decisionConfig;
        }

        if (null !== $request->decisionType) {
            @$query['DecisionType'] = $request->decisionType;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->priority) {
            @$query['Priority'] = $request->priority;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateConditionalAccessPolicy',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateConditionalAccessPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a conditional access policy.
     *
     * @remarks
     * Updates a conditional access policy.
     *
     * @param request - UpdateConditionalAccessPolicyRequest
     *
     * @returns UpdateConditionalAccessPolicyResponse
     *
     * @param UpdateConditionalAccessPolicyRequest $request
     *
     * @return UpdateConditionalAccessPolicyResponse
     */
    public function updateConditionalAccessPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateConditionalAccessPolicyWithOptions($request, $runtime);
    }

    /**
     * Updates the description of a conditional access policy.
     *
     * @remarks
     * Updates the description of a conditional access policy.
     *
     * @param request - UpdateConditionalAccessPolicyDescriptionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateConditionalAccessPolicyDescriptionResponse
     *
     * @param UpdateConditionalAccessPolicyDescriptionRequest $request
     * @param RuntimeOptions                                  $runtime
     *
     * @return UpdateConditionalAccessPolicyDescriptionResponse
     */
    public function updateConditionalAccessPolicyDescriptionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->conditionalAccessPolicyId) {
            @$query['ConditionalAccessPolicyId'] = $request->conditionalAccessPolicyId;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateConditionalAccessPolicyDescription',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateConditionalAccessPolicyDescriptionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the description of a conditional access policy.
     *
     * @remarks
     * Updates the description of a conditional access policy.
     *
     * @param request - UpdateConditionalAccessPolicyDescriptionRequest
     *
     * @returns UpdateConditionalAccessPolicyDescriptionResponse
     *
     * @param UpdateConditionalAccessPolicyDescriptionRequest $request
     *
     * @return UpdateConditionalAccessPolicyDescriptionResponse
     */
    public function updateConditionalAccessPolicyDescription($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateConditionalAccessPolicyDescriptionWithOptions($request, $runtime);
    }

    /**
     * Updates the basic information of a credential.
     *
     * @param request - UpdateCredentialRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateCredentialResponse
     *
     * @param UpdateCredentialRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return UpdateCredentialResponse
     */
    public function updateCredentialWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->credentialContent) {
            @$query['CredentialContent'] = $request->credentialContent;
        }

        if (null !== $request->credentialId) {
            @$query['CredentialId'] = $request->credentialId;
        }

        if (null !== $request->credentialName) {
            @$query['CredentialName'] = $request->credentialName;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateCredential',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateCredentialResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the basic information of a credential.
     *
     * @param request - UpdateCredentialRequest
     *
     * @returns UpdateCredentialResponse
     *
     * @param UpdateCredentialRequest $request
     *
     * @return UpdateCredentialResponse
     */
    public function updateCredential($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateCredentialWithOptions($request, $runtime);
    }

    /**
     * Updates the description of a credential.
     *
     * @param request - UpdateCredentialDescriptionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateCredentialDescriptionResponse
     *
     * @param UpdateCredentialDescriptionRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return UpdateCredentialDescriptionResponse
     */
    public function updateCredentialDescriptionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->credentialId) {
            @$query['CredentialId'] = $request->credentialId;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateCredentialDescription',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateCredentialDescriptionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the description of a credential.
     *
     * @param request - UpdateCredentialDescriptionRequest
     *
     * @returns UpdateCredentialDescriptionResponse
     *
     * @param UpdateCredentialDescriptionRequest $request
     *
     * @return UpdateCredentialDescriptionResponse
     */
    public function updateCredentialDescription($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateCredentialDescriptionWithOptions($request, $runtime);
    }

    /**
     * Updates a credential provider.
     *
     * @param request - UpdateCredentialProviderRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateCredentialProviderResponse
     *
     * @param UpdateCredentialProviderRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return UpdateCredentialProviderResponse
     */
    public function updateCredentialProviderWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->credentialProviderConfig) {
            @$query['CredentialProviderConfig'] = $request->credentialProviderConfig;
        }

        if (null !== $request->credentialProviderId) {
            @$query['CredentialProviderId'] = $request->credentialProviderId;
        }

        if (null !== $request->credentialProviderName) {
            @$query['CredentialProviderName'] = $request->credentialProviderName;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateCredentialProvider',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateCredentialProviderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a credential provider.
     *
     * @param request - UpdateCredentialProviderRequest
     *
     * @returns UpdateCredentialProviderResponse
     *
     * @param UpdateCredentialProviderRequest $request
     *
     * @return UpdateCredentialProviderResponse
     */
    public function updateCredentialProvider($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateCredentialProviderWithOptions($request, $runtime);
    }

    /**
     * Updates the description of a credential provider.
     *
     * @param request - UpdateCredentialProviderDescriptionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateCredentialProviderDescriptionResponse
     *
     * @param UpdateCredentialProviderDescriptionRequest $request
     * @param RuntimeOptions                             $runtime
     *
     * @return UpdateCredentialProviderDescriptionResponse
     */
    public function updateCredentialProviderDescriptionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->credentialProviderId) {
            @$query['CredentialProviderId'] = $request->credentialProviderId;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateCredentialProviderDescription',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateCredentialProviderDescriptionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the description of a credential provider.
     *
     * @param request - UpdateCredentialProviderDescriptionRequest
     *
     * @returns UpdateCredentialProviderDescriptionResponse
     *
     * @param UpdateCredentialProviderDescriptionRequest $request
     *
     * @return UpdateCredentialProviderDescriptionResponse
     */
    public function updateCredentialProviderDescription($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateCredentialProviderDescriptionWithOptions($request, $runtime);
    }

    /**
     * Updates custom terms.
     *
     * @param request - UpdateCustomPrivacyPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateCustomPrivacyPolicyResponse
     *
     * @param UpdateCustomPrivacyPolicyRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return UpdateCustomPrivacyPolicyResponse
     */
    public function updateCustomPrivacyPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->customPrivacyPolicyContents) {
            @$query['CustomPrivacyPolicyContents'] = $request->customPrivacyPolicyContents;
        }

        if (null !== $request->customPrivacyPolicyId) {
            @$query['CustomPrivacyPolicyId'] = $request->customPrivacyPolicyId;
        }

        if (null !== $request->customPrivacyPolicyName) {
            @$query['CustomPrivacyPolicyName'] = $request->customPrivacyPolicyName;
        }

        if (null !== $request->defaultLanguageCode) {
            @$query['DefaultLanguageCode'] = $request->defaultLanguageCode;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->userConsentType) {
            @$query['UserConsentType'] = $request->userConsentType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateCustomPrivacyPolicy',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateCustomPrivacyPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates custom terms.
     *
     * @param request - UpdateCustomPrivacyPolicyRequest
     *
     * @returns UpdateCustomPrivacyPolicyResponse
     *
     * @param UpdateCustomPrivacyPolicyRequest $request
     *
     * @return UpdateCustomPrivacyPolicyResponse
     */
    public function updateCustomPrivacyPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateCustomPrivacyPolicyWithOptions($request, $runtime);
    }

    /**
     * Modifies the brand associated with a domain name.
     *
     * @param request - UpdateDomainBrandRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDomainBrandResponse
     *
     * @param UpdateDomainBrandRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return UpdateDomainBrandResponse
     */
    public function updateDomainBrandWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->brandId) {
            @$query['BrandId'] = $request->brandId;
        }

        if (null !== $request->domainId) {
            @$query['DomainId'] = $request->domainId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateDomainBrand',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateDomainBrandResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the brand associated with a domain name.
     *
     * @param request - UpdateDomainBrandRequest
     *
     * @returns UpdateDomainBrandResponse
     *
     * @param UpdateDomainBrandRequest $request
     *
     * @return UpdateDomainBrandResponse
     */
    public function updateDomainBrand($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateDomainBrandWithOptions($request, $runtime);
    }

    /**
     * Updates the ICP filing number of a domain name.
     *
     * @param request - UpdateDomainIcpNumberRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDomainIcpNumberResponse
     *
     * @param UpdateDomainIcpNumberRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return UpdateDomainIcpNumberResponse
     */
    public function updateDomainIcpNumberWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->domainId) {
            @$query['DomainId'] = $request->domainId;
        }

        if (null !== $request->icpNumber) {
            @$query['IcpNumber'] = $request->icpNumber;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateDomainIcpNumber',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateDomainIcpNumberResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the ICP filing number of a domain name.
     *
     * @param request - UpdateDomainIcpNumberRequest
     *
     * @returns UpdateDomainIcpNumberResponse
     *
     * @param UpdateDomainIcpNumberRequest $request
     *
     * @return UpdateDomainIcpNumberResponse
     */
    public function updateDomainIcpNumber($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateDomainIcpNumberWithOptions($request, $runtime);
    }

    /**
     * Updates a federated trust source.
     *
     * @param request - UpdateFederatedCredentialProviderRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateFederatedCredentialProviderResponse
     *
     * @param UpdateFederatedCredentialProviderRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return UpdateFederatedCredentialProviderResponse
     */
    public function updateFederatedCredentialProviderWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->federatedCredentialProviderId) {
            @$query['FederatedCredentialProviderId'] = $request->federatedCredentialProviderId;
        }

        if (null !== $request->federatedCredentialProviderName) {
            @$query['FederatedCredentialProviderName'] = $request->federatedCredentialProviderName;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->networkAccessEndpointId) {
            @$query['NetworkAccessEndpointId'] = $request->networkAccessEndpointId;
        }

        if (null !== $request->oidcProviderConfig) {
            @$query['OidcProviderConfig'] = $request->oidcProviderConfig;
        }

        if (null !== $request->pkcs7ProviderConfig) {
            @$query['Pkcs7ProviderConfig'] = $request->pkcs7ProviderConfig;
        }

        if (null !== $request->privateCaProviderConfig) {
            @$query['PrivateCaProviderConfig'] = $request->privateCaProviderConfig;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateFederatedCredentialProvider',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateFederatedCredentialProviderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a federated trust source.
     *
     * @param request - UpdateFederatedCredentialProviderRequest
     *
     * @returns UpdateFederatedCredentialProviderResponse
     *
     * @param UpdateFederatedCredentialProviderRequest $request
     *
     * @return UpdateFederatedCredentialProviderResponse
     */
    public function updateFederatedCredentialProvider($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateFederatedCredentialProviderWithOptions($request, $runtime);
    }

    /**
     * Updates the description of a federated trust source.
     *
     * @param request - UpdateFederatedCredentialProviderDescriptionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateFederatedCredentialProviderDescriptionResponse
     *
     * @param UpdateFederatedCredentialProviderDescriptionRequest $request
     * @param RuntimeOptions                                      $runtime
     *
     * @return UpdateFederatedCredentialProviderDescriptionResponse
     */
    public function updateFederatedCredentialProviderDescriptionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->federatedCredentialProviderId) {
            @$query['FederatedCredentialProviderId'] = $request->federatedCredentialProviderId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateFederatedCredentialProviderDescription',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateFederatedCredentialProviderDescriptionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the description of a federated trust source.
     *
     * @param request - UpdateFederatedCredentialProviderDescriptionRequest
     *
     * @returns UpdateFederatedCredentialProviderDescriptionResponse
     *
     * @param UpdateFederatedCredentialProviderDescriptionRequest $request
     *
     * @return UpdateFederatedCredentialProviderDescriptionResponse
     */
    public function updateFederatedCredentialProviderDescription($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateFederatedCredentialProviderDescriptionWithOptions($request, $runtime);
    }

    /**
     * Updates the information about an account group in Identity as a Service (IDaaS) Employee Identity and Access Management (EIAM). If the information is empty, the information is not updated by default.
     *
     * @param request - UpdateGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateGroupResponse
     *
     * @param UpdateGroupRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return UpdateGroupResponse
     */
    public function updateGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupExternalId) {
            @$query['GroupExternalId'] = $request->groupExternalId;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->groupName) {
            @$query['GroupName'] = $request->groupName;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateGroup',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the information about an account group in Identity as a Service (IDaaS) Employee Identity and Access Management (EIAM). If the information is empty, the information is not updated by default.
     *
     * @param request - UpdateGroupRequest
     *
     * @returns UpdateGroupResponse
     *
     * @param UpdateGroupRequest $request
     *
     * @return UpdateGroupResponse
     */
    public function updateGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateGroupWithOptions($request, $runtime);
    }

    /**
     * Updates the description of an Identity as a Service (IDaaS) Employee Identity and Access Management (EIAM) account group.
     *
     * @param request - UpdateGroupDescriptionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateGroupDescriptionResponse
     *
     * @param UpdateGroupDescriptionRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return UpdateGroupDescriptionResponse
     */
    public function updateGroupDescriptionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateGroupDescription',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateGroupDescriptionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the description of an Identity as a Service (IDaaS) Employee Identity and Access Management (EIAM) account group.
     *
     * @param request - UpdateGroupDescriptionRequest
     *
     * @returns UpdateGroupDescriptionResponse
     *
     * @param UpdateGroupDescriptionRequest $request
     *
     * @return UpdateGroupDescriptionResponse
     */
    public function updateGroupDescription($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateGroupDescriptionWithOptions($request, $runtime);
    }

    /**
     * Updates the basic configuration information of an identity provider.
     *
     * @param request - UpdateIdentityProviderRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateIdentityProviderResponse
     *
     * @param UpdateIdentityProviderRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return UpdateIdentityProviderResponse
     */
    public function updateIdentityProviderWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dingtalkAppConfig) {
            @$query['DingtalkAppConfig'] = $request->dingtalkAppConfig;
        }

        if (null !== $request->identityProviderId) {
            @$query['IdentityProviderId'] = $request->identityProviderId;
        }

        if (null !== $request->identityProviderName) {
            @$query['IdentityProviderName'] = $request->identityProviderName;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->larkConfig) {
            @$query['LarkConfig'] = $request->larkConfig;
        }

        if (null !== $request->ldapConfig) {
            @$query['LdapConfig'] = $request->ldapConfig;
        }

        if (null !== $request->logoUrl) {
            @$query['LogoUrl'] = $request->logoUrl;
        }

        if (null !== $request->networkAccessEndpointId) {
            @$query['NetworkAccessEndpointId'] = $request->networkAccessEndpointId;
        }

        if (null !== $request->oidcConfig) {
            @$query['OidcConfig'] = $request->oidcConfig;
        }

        if (null !== $request->samlConfig) {
            @$query['SamlConfig'] = $request->samlConfig;
        }

        if (null !== $request->weComConfig) {
            @$query['WeComConfig'] = $request->weComConfig;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateIdentityProvider',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateIdentityProviderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the basic configuration information of an identity provider.
     *
     * @param request - UpdateIdentityProviderRequest
     *
     * @returns UpdateIdentityProviderResponse
     *
     * @param UpdateIdentityProviderRequest $request
     *
     * @return UpdateIdentityProviderResponse
     */
    public function updateIdentityProvider($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateIdentityProviderWithOptions($request, $runtime);
    }

    /**
     * Modifies the description of a specified EIAM instance.
     *
     * @param request - UpdateInstanceDescriptionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateInstanceDescriptionResponse
     *
     * @param UpdateInstanceDescriptionRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return UpdateInstanceDescriptionResponse
     */
    public function updateInstanceDescriptionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateInstanceDescription',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateInstanceDescriptionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the description of a specified EIAM instance.
     *
     * @param request - UpdateInstanceDescriptionRequest
     *
     * @returns UpdateInstanceDescriptionResponse
     *
     * @param UpdateInstanceDescriptionRequest $request
     *
     * @return UpdateInstanceDescriptionResponse
     */
    public function updateInstanceDescription($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateInstanceDescriptionWithOptions($request, $runtime);
    }

    /**
     * Updates the name of a dedicated network access endpoint.
     *
     * @param request - UpdateNetworkAccessEndpointNameRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateNetworkAccessEndpointNameResponse
     *
     * @param UpdateNetworkAccessEndpointNameRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return UpdateNetworkAccessEndpointNameResponse
     */
    public function updateNetworkAccessEndpointNameWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->networkAccessEndpointId) {
            @$query['NetworkAccessEndpointId'] = $request->networkAccessEndpointId;
        }

        if (null !== $request->networkAccessEndpointName) {
            @$query['NetworkAccessEndpointName'] = $request->networkAccessEndpointName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateNetworkAccessEndpointName',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateNetworkAccessEndpointNameResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the name of a dedicated network access endpoint.
     *
     * @param request - UpdateNetworkAccessEndpointNameRequest
     *
     * @returns UpdateNetworkAccessEndpointNameResponse
     *
     * @param UpdateNetworkAccessEndpointNameRequest $request
     *
     * @return UpdateNetworkAccessEndpointNameResponse
     */
    public function updateNetworkAccessEndpointName($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateNetworkAccessEndpointNameWithOptions($request, $runtime);
    }

    /**
     * Updates a network zone object.
     *
     * @param request - UpdateNetworkZoneRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateNetworkZoneResponse
     *
     * @param UpdateNetworkZoneRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return UpdateNetworkZoneResponse
     */
    public function updateNetworkZoneWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->ipv4Cidrs) {
            @$query['Ipv4Cidrs'] = $request->ipv4Cidrs;
        }

        if (null !== $request->ipv6Cidrs) {
            @$query['Ipv6Cidrs'] = $request->ipv6Cidrs;
        }

        if (null !== $request->networkZoneId) {
            @$query['NetworkZoneId'] = $request->networkZoneId;
        }

        if (null !== $request->networkZoneName) {
            @$query['NetworkZoneName'] = $request->networkZoneName;
        }

        if (null !== $request->vpcId) {
            @$query['VpcId'] = $request->vpcId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateNetworkZone',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateNetworkZoneResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a network zone object.
     *
     * @param request - UpdateNetworkZoneRequest
     *
     * @returns UpdateNetworkZoneResponse
     *
     * @param UpdateNetworkZoneRequest $request
     *
     * @return UpdateNetworkZoneResponse
     */
    public function updateNetworkZone($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateNetworkZoneWithOptions($request, $runtime);
    }

    /**
     * Updates the description of a network zone object.
     *
     * @param request - UpdateNetworkZoneDescriptionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateNetworkZoneDescriptionResponse
     *
     * @param UpdateNetworkZoneDescriptionRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return UpdateNetworkZoneDescriptionResponse
     */
    public function updateNetworkZoneDescriptionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->networkZoneId) {
            @$query['NetworkZoneId'] = $request->networkZoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateNetworkZoneDescription',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateNetworkZoneDescriptionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the description of a network zone object.
     *
     * @param request - UpdateNetworkZoneDescriptionRequest
     *
     * @returns UpdateNetworkZoneDescriptionResponse
     *
     * @param UpdateNetworkZoneDescriptionRequest $request
     *
     * @return UpdateNetworkZoneDescriptionResponse
     */
    public function updateNetworkZoneDescription($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateNetworkZoneDescriptionWithOptions($request, $runtime);
    }

    /**
     * Updates the basic information about an Employee Identity and Access Management (EIAM) organization. The basic information about the organization is not updated by default if no parameter is specified.
     *
     * @param request - UpdateOrganizationalUnitRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateOrganizationalUnitResponse
     *
     * @param UpdateOrganizationalUnitRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return UpdateOrganizationalUnitResponse
     */
    public function updateOrganizationalUnitWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->organizationalUnitId) {
            @$query['OrganizationalUnitId'] = $request->organizationalUnitId;
        }

        if (null !== $request->organizationalUnitName) {
            @$query['OrganizationalUnitName'] = $request->organizationalUnitName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateOrganizationalUnit',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateOrganizationalUnitResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the basic information about an Employee Identity and Access Management (EIAM) organization. The basic information about the organization is not updated by default if no parameter is specified.
     *
     * @param request - UpdateOrganizationalUnitRequest
     *
     * @returns UpdateOrganizationalUnitResponse
     *
     * @param UpdateOrganizationalUnitRequest $request
     *
     * @return UpdateOrganizationalUnitResponse
     */
    public function updateOrganizationalUnit($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateOrganizationalUnitWithOptions($request, $runtime);
    }

    /**
     * Modifies the description of an Employee Identity and Access Management (EIAM) organization.
     *
     * @param request - UpdateOrganizationalUnitDescriptionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateOrganizationalUnitDescriptionResponse
     *
     * @param UpdateOrganizationalUnitDescriptionRequest $request
     * @param RuntimeOptions                             $runtime
     *
     * @return UpdateOrganizationalUnitDescriptionResponse
     */
    public function updateOrganizationalUnitDescriptionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->organizationalUnitId) {
            @$query['OrganizationalUnitId'] = $request->organizationalUnitId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateOrganizationalUnitDescription',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateOrganizationalUnitDescriptionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the description of an Employee Identity and Access Management (EIAM) organization.
     *
     * @param request - UpdateOrganizationalUnitDescriptionRequest
     *
     * @returns UpdateOrganizationalUnitDescriptionResponse
     *
     * @param UpdateOrganizationalUnitDescriptionRequest $request
     *
     * @return UpdateOrganizationalUnitDescriptionResponse
     */
    public function updateOrganizationalUnitDescription($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateOrganizationalUnitDescriptionWithOptions($request, $runtime);
    }

    /**
     * Updates the parent organization ID of an organization in Identity as a Service (IDaaS) Employee Identity and Access Management (EIAM). In this case, the organization is moved from a parent node to a new node.
     *
     * @param request - UpdateOrganizationalUnitParentIdRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateOrganizationalUnitParentIdResponse
     *
     * @param UpdateOrganizationalUnitParentIdRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return UpdateOrganizationalUnitParentIdResponse
     */
    public function updateOrganizationalUnitParentIdWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->organizationalUnitId) {
            @$query['OrganizationalUnitId'] = $request->organizationalUnitId;
        }

        if (null !== $request->parentId) {
            @$query['ParentId'] = $request->parentId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateOrganizationalUnitParentId',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateOrganizationalUnitParentIdResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the parent organization ID of an organization in Identity as a Service (IDaaS) Employee Identity and Access Management (EIAM). In this case, the organization is moved from a parent node to a new node.
     *
     * @param request - UpdateOrganizationalUnitParentIdRequest
     *
     * @returns UpdateOrganizationalUnitParentIdResponse
     *
     * @param UpdateOrganizationalUnitParentIdRequest $request
     *
     * @return UpdateOrganizationalUnitParentIdResponse
     */
    public function updateOrganizationalUnitParentId($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateOrganizationalUnitParentIdWithOptions($request, $runtime);
    }

    /**
     * Modifies the scope permissions of a specified resource server.
     *
     * @param request - UpdateResourceServerScopeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateResourceServerScopeResponse
     *
     * @param UpdateResourceServerScopeRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return UpdateResourceServerScopeResponse
     */
    public function updateResourceServerScopeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationId) {
            @$query['ApplicationId'] = $request->applicationId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->resourceServerScopeId) {
            @$query['ResourceServerScopeId'] = $request->resourceServerScopeId;
        }

        if (null !== $request->resourceServerScopeName) {
            @$query['ResourceServerScopeName'] = $request->resourceServerScopeName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateResourceServerScope',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateResourceServerScopeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the scope permissions of a specified resource server.
     *
     * @param request - UpdateResourceServerScopeRequest
     *
     * @returns UpdateResourceServerScopeResponse
     *
     * @param UpdateResourceServerScopeRequest $request
     *
     * @return UpdateResourceServerScopeResponse
     */
    public function updateResourceServerScope($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateResourceServerScopeWithOptions($request, $runtime);
    }

    /**
     * Updates a trusted origin in a specified EIAM instance.
     *
     * @remarks
     * Updates a trusted origin in a specified EIAM instance.
     *
     * @param request - UpdateTrustedOriginRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateTrustedOriginResponse
     *
     * @param UpdateTrustedOriginRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return UpdateTrustedOriginResponse
     */
    public function updateTrustedOriginWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->trustOriginName) {
            @$query['TrustOriginName'] = $request->trustOriginName;
        }

        if (null !== $request->trustedOriginId) {
            @$query['TrustedOriginId'] = $request->trustedOriginId;
        }

        if (null !== $request->trustedOriginScene) {
            @$query['TrustedOriginScene'] = $request->trustedOriginScene;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateTrustedOrigin',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateTrustedOriginResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a trusted origin in a specified EIAM instance.
     *
     * @remarks
     * Updates a trusted origin in a specified EIAM instance.
     *
     * @param request - UpdateTrustedOriginRequest
     *
     * @returns UpdateTrustedOriginResponse
     *
     * @param UpdateTrustedOriginRequest $request
     *
     * @return UpdateTrustedOriginResponse
     */
    public function updateTrustedOrigin($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateTrustedOriginWithOptions($request, $runtime);
    }

    /**
     * Updates the basic information of an EIAM account.
     *
     * @param request - UpdateUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateUserResponse
     *
     * @param UpdateUserRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return UpdateUserResponse
     */
    public function updateUserWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->customFields) {
            @$query['CustomFields'] = $request->customFields;
        }

        if (null !== $request->displayName) {
            @$query['DisplayName'] = $request->displayName;
        }

        if (null !== $request->email) {
            @$query['Email'] = $request->email;
        }

        if (null !== $request->emailVerified) {
            @$query['EmailVerified'] = $request->emailVerified;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->phoneNumberVerified) {
            @$query['PhoneNumberVerified'] = $request->phoneNumberVerified;
        }

        if (null !== $request->phoneRegion) {
            @$query['PhoneRegion'] = $request->phoneRegion;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        if (null !== $request->username) {
            @$query['Username'] = $request->username;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateUser',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the basic information of an EIAM account.
     *
     * @param request - UpdateUserRequest
     *
     * @returns UpdateUserResponse
     *
     * @param UpdateUserRequest $request
     *
     * @return UpdateUserResponse
     */
    public function updateUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateUserWithOptions($request, $runtime);
    }

    /**
     * Updates a user\\"s description.
     *
     * @param request - UpdateUserDescriptionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateUserDescriptionResponse
     *
     * @param UpdateUserDescriptionRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return UpdateUserDescriptionResponse
     */
    public function updateUserDescriptionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateUserDescription',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateUserDescriptionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a user\\"s description.
     *
     * @param request - UpdateUserDescriptionRequest
     *
     * @returns UpdateUserDescriptionResponse
     *
     * @param UpdateUserDescriptionRequest $request
     *
     * @return UpdateUserDescriptionResponse
     */
    public function updateUserDescription($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateUserDescriptionWithOptions($request, $runtime);
    }

    /**
     * Updates the password of a specified EIAM account. The password must comply with the password policy configured in the console.
     *
     * @param request - UpdateUserPasswordRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateUserPasswordResponse
     *
     * @param UpdateUserPasswordRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return UpdateUserPasswordResponse
     */
    public function updateUserPasswordWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->password) {
            @$query['Password'] = $request->password;
        }

        if (null !== $request->passwordForcedUpdateStatus) {
            @$query['PasswordForcedUpdateStatus'] = $request->passwordForcedUpdateStatus;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        if (null !== $request->userNotificationChannels) {
            @$query['UserNotificationChannels'] = $request->userNotificationChannels;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateUserPassword',
            'version' => '2021-12-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateUserPasswordResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the password of a specified EIAM account. The password must comply with the password policy configured in the console.
     *
     * @param request - UpdateUserPasswordRequest
     *
     * @returns UpdateUserPasswordResponse
     *
     * @param UpdateUserPasswordRequest $request
     *
     * @return UpdateUserPasswordResponse
     */
    public function updateUserPassword($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateUserPasswordWithOptions($request, $runtime);
    }
}
