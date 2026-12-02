<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Wyota\V20210420;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Wyota\V20210420\Models\AddTerminalRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\AddTerminalResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\AddTerminalsRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\AddTerminalsResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\BindAccountLessLoginUserRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\BindAccountLessLoginUserResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\BindPasswordFreeLoginUserRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\BindPasswordFreeLoginUserResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\CloseFeedbackIssueRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\CloseFeedbackIssueResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\CreateUserInvitationCodeRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\CreateUserInvitationCodeResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\DeleteClientsRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\DeleteClientsResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\DeleteCustomResourceRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\DeleteCustomResourceResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\DeleteTerminalGroupRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\DeleteTerminalGroupResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\DeleteTerminalPolicyRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\DeleteTerminalPolicyResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\DescribeClientsRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\DescribeClientsResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\GetCustomResourceStatsRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\GetCustomResourceStatsResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\GetOrCreateInvitationCodeRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\GetOrCreateInvitationCodeResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\GetTerminalCountRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\GetTerminalCountResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\ListTerminalRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\ListTerminalResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\ListVersionDistributionRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\ListVersionDistributionResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\SendOpsMessageToTerminalsRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\SendOpsMessageToTerminalsResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\SetLocationInfoRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\SetLocationInfoResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\UnbindAccountLessLoginUserRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\UnbindAccountLessLoginUserResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\UnbindCustomDomainRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\UnbindCustomDomainResponse;
use AlibabaCloud\SDK\Wyota\V20210420\Models\UnbindPasswordFreeLoginUserRequest;
use AlibabaCloud\SDK\Wyota\V20210420\Models\UnbindPasswordFreeLoginUserResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Wyota extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'wyota';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('wyota', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * 添加终端.
     *
     * @param request - AddTerminalRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddTerminalResponse
     *
     * @param AddTerminalRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return AddTerminalResponse
     */
    public function addTerminalWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->alias) {
            @$body['Alias'] = $request->alias;
        }

        if (null !== $request->clientType) {
            @$body['ClientType'] = $request->clientType;
        }

        if (null !== $request->mainBizType) {
            @$body['MainBizType'] = $request->mainBizType;
        }

        if (null !== $request->serialNumber) {
            @$body['SerialNumber'] = $request->serialNumber;
        }

        if (null !== $request->terminalGroupId) {
            @$body['TerminalGroupId'] = $request->terminalGroupId;
        }

        if (null !== $request->uuid) {
            @$body['Uuid'] = $request->uuid;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AddTerminal',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddTerminalResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 添加终端.
     *
     * @param request - AddTerminalRequest
     *
     * @returns AddTerminalResponse
     *
     * @param AddTerminalRequest $request
     *
     * @return AddTerminalResponse
     */
    public function addTerminal($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addTerminalWithOptions($request, $runtime);
    }

    /**
     * 添加终端.
     *
     * @param request - AddTerminalsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddTerminalsResponse
     *
     * @param AddTerminalsRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return AddTerminalsResponse
     */
    public function addTerminalsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        $bodyFlat = [];
        if (null !== $request->addTerminalParams) {
            @$bodyFlat['AddTerminalParams'] = $request->addTerminalParams;
        }

        if (null !== $request->mainBizType) {
            @$body['MainBizType'] = $request->mainBizType;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AddTerminals',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddTerminalsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 添加终端.
     *
     * @param request - AddTerminalsRequest
     *
     * @returns AddTerminalsResponse
     *
     * @param AddTerminalsRequest $request
     *
     * @return AddTerminalsResponse
     */
    public function addTerminals($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addTerminalsWithOptions($request, $runtime);
    }

    /**
     * 绑定免账号登录用户.
     *
     * @param request - BindAccountLessLoginUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BindAccountLessLoginUserResponse
     *
     * @param BindAccountLessLoginUserRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return BindAccountLessLoginUserResponse
     */
    public function bindAccountLessLoginUserWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->endUserId) {
            @$body['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->serialNumber) {
            @$body['SerialNumber'] = $request->serialNumber;
        }

        if (null !== $request->uuid) {
            @$body['Uuid'] = $request->uuid;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'BindAccountLessLoginUser',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return BindAccountLessLoginUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 绑定免账号登录用户.
     *
     * @param request - BindAccountLessLoginUserRequest
     *
     * @returns BindAccountLessLoginUserResponse
     *
     * @param BindAccountLessLoginUserRequest $request
     *
     * @return BindAccountLessLoginUserResponse
     */
    public function bindAccountLessLoginUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->bindAccountLessLoginUserWithOptions($request, $runtime);
    }

    /**
     * 绑定免账号登录用户.
     *
     * @param request - BindPasswordFreeLoginUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BindPasswordFreeLoginUserResponse
     *
     * @param BindPasswordFreeLoginUserRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return BindPasswordFreeLoginUserResponse
     */
    public function bindPasswordFreeLoginUserWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->endUserId) {
            @$body['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->mainBizType) {
            @$body['MainBizType'] = $request->mainBizType;
        }

        if (null !== $request->serialNumber) {
            @$body['SerialNumber'] = $request->serialNumber;
        }

        if (null !== $request->uuid) {
            @$body['Uuid'] = $request->uuid;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'BindPasswordFreeLoginUser',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return BindPasswordFreeLoginUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 绑定免账号登录用户.
     *
     * @param request - BindPasswordFreeLoginUserRequest
     *
     * @returns BindPasswordFreeLoginUserResponse
     *
     * @param BindPasswordFreeLoginUserRequest $request
     *
     * @return BindPasswordFreeLoginUserResponse
     */
    public function bindPasswordFreeLoginUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->bindPasswordFreeLoginUserWithOptions($request, $runtime);
    }

    /**
     * Closes a feedback record by issue ID and specifies the reason for closing.
     *
     * @param request - CloseFeedbackIssueRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CloseFeedbackIssueResponse
     *
     * @param CloseFeedbackIssueRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return CloseFeedbackIssueResponse
     */
    public function closeFeedbackIssueWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->closeReason) {
            @$body['CloseReason'] = $request->closeReason;
        }

        if (null !== $request->issueId) {
            @$body['IssueId'] = $request->issueId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CloseFeedbackIssue',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CloseFeedbackIssueResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Closes a feedback record by issue ID and specifies the reason for closing.
     *
     * @param request - CloseFeedbackIssueRequest
     *
     * @returns CloseFeedbackIssueResponse
     *
     * @param CloseFeedbackIssueRequest $request
     *
     * @return CloseFeedbackIssueResponse
     */
    public function closeFeedbackIssue($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->closeFeedbackIssueWithOptions($request, $runtime);
    }

    /**
     * Creates dedicated terminal management invitation codes for one or more users under the current Alibaba Cloud account, generates an eight-digit code for each user, and uniformly specifies the terminal group and validity period.
     *
     * @remarks
     * ## Usage notes
     * - Call this operation over HTTPS POST, sign the request by using an AccessKey pair or STS credentials, and grant the ecd:CreateUserInvitationCode permission. You can only create management codes for users and terminal groups that belong to the Alibaba Cloud account of the caller identity.
     * - You must specify either EndUserIds or the single-user compatible parameter EndUserId. Batch requests support 1 to 100 users. An independent eight-digit management code is generated for each user. Empty items or duplicate users are not supported.
     * - Users in a single request use the same TerminalGroupId and ValidityMinutes. Repeated calls can create multiple different management codes for the same user.
     * - Both users and groups must already exist and belong to the current account. The group cannot be in the deleted state. After parameter and user validation passes, the entire batch is written. The system does not create codes user by user and return partial results.
     * - A management code is a terminal redemption credential. Provide it to the corresponding user only through trusted channels and avoid recording the complete code in public logs.
     * - The returned Data is always an array, even if only one code is created, in which case it is a single-element array. Creating a code does not mean that the terminal has completed management. A UUID and binding time are generated only after the device uses the code to complete management.
     * - Status indicates only the usage status: ACTIVE means unused, and USED means used. To determine whether a code has expired, refer to the Expired field returned by the server. The EXPIRED status is not used.
     * - This operation does not have a ClientToken parameter for business idempotence. Resending a creation request may generate a new management code. If you encounter uncertain results such as timeouts, check whether the code has been created before retrying unconditionally.
     *
     * @param request - CreateUserInvitationCodeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateUserInvitationCodeResponse
     *
     * @param CreateUserInvitationCodeRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return CreateUserInvitationCodeResponse
     */
    public function createUserInvitationCodeWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->endUserId) {
            @$body['EndUserId'] = $request->endUserId;
        }

        if (null !== $request->endUserIds) {
            @$body['EndUserIds'] = $request->endUserIds;
        }

        if (null !== $request->terminalGroupId) {
            @$body['TerminalGroupId'] = $request->terminalGroupId;
        }

        if (null !== $request->validityMinutes) {
            @$body['ValidityMinutes'] = $request->validityMinutes;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateUserInvitationCode',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateUserInvitationCodeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates dedicated terminal management invitation codes for one or more users under the current Alibaba Cloud account, generates an eight-digit code for each user, and uniformly specifies the terminal group and validity period.
     *
     * @remarks
     * ## Usage notes
     * - Call this operation over HTTPS POST, sign the request by using an AccessKey pair or STS credentials, and grant the ecd:CreateUserInvitationCode permission. You can only create management codes for users and terminal groups that belong to the Alibaba Cloud account of the caller identity.
     * - You must specify either EndUserIds or the single-user compatible parameter EndUserId. Batch requests support 1 to 100 users. An independent eight-digit management code is generated for each user. Empty items or duplicate users are not supported.
     * - Users in a single request use the same TerminalGroupId and ValidityMinutes. Repeated calls can create multiple different management codes for the same user.
     * - Both users and groups must already exist and belong to the current account. The group cannot be in the deleted state. After parameter and user validation passes, the entire batch is written. The system does not create codes user by user and return partial results.
     * - A management code is a terminal redemption credential. Provide it to the corresponding user only through trusted channels and avoid recording the complete code in public logs.
     * - The returned Data is always an array, even if only one code is created, in which case it is a single-element array. Creating a code does not mean that the terminal has completed management. A UUID and binding time are generated only after the device uses the code to complete management.
     * - Status indicates only the usage status: ACTIVE means unused, and USED means used. To determine whether a code has expired, refer to the Expired field returned by the server. The EXPIRED status is not used.
     * - This operation does not have a ClientToken parameter for business idempotence. Resending a creation request may generate a new management code. If you encounter uncertain results such as timeouts, check whether the code has been created before retrying unconditionally.
     *
     * @param request - CreateUserInvitationCodeRequest
     *
     * @returns CreateUserInvitationCodeResponse
     *
     * @param CreateUserInvitationCodeRequest $request
     *
     * @return CreateUserInvitationCodeResponse
     */
    public function createUserInvitationCode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createUserInvitationCodeWithOptions($request, $runtime);
    }

    /**
     * Removes endpoint devices from management based on their UUIDs.
     *
     * @param request - DeleteClientsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteClientsResponse
     *
     * @param DeleteClientsRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return DeleteClientsResponse
     */
    public function deleteClientsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->callerAliUid) {
            @$query['CallerAliUid'] = $request->callerAliUid;
        }

        $body = [];
        if (null !== $request->inManage) {
            @$body['InManage'] = $request->inManage;
        }

        $bodyFlat = [];
        if (null !== $request->uuids) {
            @$bodyFlat['Uuids'] = $request->uuids;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteClients',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteClientsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes endpoint devices from management based on their UUIDs.
     *
     * @param request - DeleteClientsRequest
     *
     * @returns DeleteClientsResponse
     *
     * @param DeleteClientsRequest $request
     *
     * @return DeleteClientsResponse
     */
    public function deleteClients($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteClientsWithOptions($request, $runtime);
    }

    /**
     * Deletes a custom resource.
     *
     * @param request - DeleteCustomResourceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteCustomResourceResponse
     *
     * @param DeleteCustomResourceRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteCustomResourceResponse
     */
    public function deleteCustomResourceWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->customResourceId) {
            @$body['CustomResourceId'] = $request->customResourceId;
        }

        if (null !== $request->mainBizType) {
            @$body['MainBizType'] = $request->mainBizType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteCustomResource',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteCustomResourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a custom resource.
     *
     * @param request - DeleteCustomResourceRequest
     *
     * @returns DeleteCustomResourceResponse
     *
     * @param DeleteCustomResourceRequest $request
     *
     * @return DeleteCustomResourceResponse
     */
    public function deleteCustomResource($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteCustomResourceWithOptions($request, $runtime);
    }

    /**
     * Deletes a specified terminal group by terminal group ID.
     *
     * @param request - DeleteTerminalGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteTerminalGroupResponse
     *
     * @param DeleteTerminalGroupRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DeleteTerminalGroupResponse
     */
    public function deleteTerminalGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->mainBizType) {
            @$body['MainBizType'] = $request->mainBizType;
        }

        if (null !== $request->terminalGroupId) {
            @$body['TerminalGroupId'] = $request->terminalGroupId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteTerminalGroup',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteTerminalGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a specified terminal group by terminal group ID.
     *
     * @param request - DeleteTerminalGroupRequest
     *
     * @returns DeleteTerminalGroupResponse
     *
     * @param DeleteTerminalGroupRequest $request
     *
     * @return DeleteTerminalGroupResponse
     */
    public function deleteTerminalGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteTerminalGroupWithOptions($request, $runtime);
    }

    /**
     * Deletes an endpoint policy.
     *
     * @param request - DeleteTerminalPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteTerminalPolicyResponse
     *
     * @param DeleteTerminalPolicyRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteTerminalPolicyResponse
     */
    public function deleteTerminalPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->terminalPolicyId) {
            @$body['TerminalPolicyId'] = $request->terminalPolicyId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteTerminalPolicy',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteTerminalPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an endpoint policy.
     *
     * @param request - DeleteTerminalPolicyRequest
     *
     * @returns DeleteTerminalPolicyResponse
     *
     * @param DeleteTerminalPolicyRequest $request
     *
     * @return DeleteTerminalPolicyResponse
     */
    public function deleteTerminalPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteTerminalPolicyWithOptions($request, $runtime);
    }

    /**
     * Queries the information of all managed clients.
     *
     * @param request - DescribeClientsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeClientsResponse
     *
     * @param DescribeClientsRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DescribeClientsResponse
     */
    public function describeClientsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->callerAliUid) {
            @$query['CallerAliUid'] = $request->callerAliUid;
        }

        $body = [];
        if (null !== $request->clientType) {
            @$body['ClientType'] = $request->clientType;
        }

        if (null !== $request->customResourceId) {
            @$body['CustomResourceId'] = $request->customResourceId;
        }

        if (null !== $request->customResourceStatus) {
            @$body['CustomResourceStatus'] = $request->customResourceStatus;
        }

        if (null !== $request->inManage) {
            @$body['InManage'] = $request->inManage;
        }

        if (null !== $request->includeSubGroups) {
            @$body['IncludeSubGroups'] = $request->includeSubGroups;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->model) {
            @$body['Model'] = $request->model;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->onlineStatus) {
            @$body['OnlineStatus'] = $request->onlineStatus;
        }

        if (null !== $request->platform) {
            @$body['Platform'] = $request->platform;
        }

        if (null !== $request->searchKeyword) {
            @$body['SearchKeyword'] = $request->searchKeyword;
        }

        if (null !== $request->terminalGroupId) {
            @$body['TerminalGroupId'] = $request->terminalGroupId;
        }

        $bodyFlat = [];
        if (null !== $request->uuids) {
            @$bodyFlat['Uuids'] = $request->uuids;
        }

        if (null !== $request->withBindUser) {
            @$body['WithBindUser'] = $request->withBindUser;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeClients',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeClientsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the information of all managed clients.
     *
     * @param request - DescribeClientsRequest
     *
     * @returns DescribeClientsResponse
     *
     * @param DescribeClientsRequest $request
     *
     * @return DescribeClientsResponse
     */
    public function describeClients($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeClientsWithOptions($request, $runtime);
    }

    /**
     * Retrieves custom resource statistics information.
     *
     * @param request - GetCustomResourceStatsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCustomResourceStatsResponse
     *
     * @param GetCustomResourceStatsRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return GetCustomResourceStatsResponse
     */
    public function getCustomResourceStatsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->mainBizType) {
            @$body['MainBizType'] = $request->mainBizType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetCustomResourceStats',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetCustomResourceStatsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves custom resource statistics information.
     *
     * @param request - GetCustomResourceStatsRequest
     *
     * @returns GetCustomResourceStatsResponse
     *
     * @param GetCustomResourceStatsRequest $request
     *
     * @return GetCustomResourceStatsResponse
     */
    public function getCustomResourceStats($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getCustomResourceStatsWithOptions($request, $runtime);
    }

    /**
     * Retrieves the invitation code for desktop client management. In query mode, if only TerminalGroupId is specified, the current invitation code and its expiration status are returned. In creation mode, if TerminalGroupId and an expiration duration (ExpireDays or ExpireMinutes) are specified, a new code is generated and overwrites the existing invitation code.
     *
     * @param request - GetOrCreateInvitationCodeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetOrCreateInvitationCodeResponse
     *
     * @param GetOrCreateInvitationCodeRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return GetOrCreateInvitationCodeResponse
     */
    public function getOrCreateInvitationCodeWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->expireDays) {
            @$body['ExpireDays'] = $request->expireDays;
        }

        if (null !== $request->expireMinutes) {
            @$body['ExpireMinutes'] = $request->expireMinutes;
        }

        if (null !== $request->terminalGroupId) {
            @$body['TerminalGroupId'] = $request->terminalGroupId;
        }

        if (null !== $request->type) {
            @$body['Type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetOrCreateInvitationCode',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetOrCreateInvitationCodeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the invitation code for desktop client management. In query mode, if only TerminalGroupId is specified, the current invitation code and its expiration status are returned. In creation mode, if TerminalGroupId and an expiration duration (ExpireDays or ExpireMinutes) are specified, a new code is generated and overwrites the existing invitation code.
     *
     * @param request - GetOrCreateInvitationCodeRequest
     *
     * @returns GetOrCreateInvitationCodeResponse
     *
     * @param GetOrCreateInvitationCodeRequest $request
     *
     * @return GetOrCreateInvitationCodeResponse
     */
    public function getOrCreateInvitationCode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getOrCreateInvitationCodeWithOptions($request, $runtime);
    }

    /**
     * Retrieves the number of terminals.
     *
     * @param request - GetTerminalCountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetTerminalCountResponse
     *
     * @param GetTerminalCountRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return GetTerminalCountResponse
     */
    public function getTerminalCountWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clientType) {
            @$body['ClientType'] = $request->clientType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetTerminalCount',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetTerminalCountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the number of terminals.
     *
     * @param request - GetTerminalCountRequest
     *
     * @returns GetTerminalCountResponse
     *
     * @param GetTerminalCountRequest $request
     *
     * @return GetTerminalCountResponse
     */
    public function getTerminalCount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getTerminalCountWithOptions($request, $runtime);
    }

    /**
     * 查询终端列表.
     *
     * @param request - ListTerminalRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTerminalResponse
     *
     * @param ListTerminalRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return ListTerminalResponse
     */
    public function listTerminalWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->alias) {
            @$body['Alias'] = $request->alias;
        }

        if (null !== $request->buildId) {
            @$body['BuildId'] = $request->buildId;
        }

        if (null !== $request->clientType) {
            @$body['ClientType'] = $request->clientType;
        }

        if (null !== $request->inManage) {
            @$body['InManage'] = $request->inManage;
        }

        if (null !== $request->ipv4) {
            @$body['Ipv4'] = $request->ipv4;
        }

        if (null !== $request->locationInfo) {
            @$body['LocationInfo'] = $request->locationInfo;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->model) {
            @$body['Model'] = $request->model;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->searchKeyword) {
            @$body['SearchKeyword'] = $request->searchKeyword;
        }

        if (null !== $request->serialNumber) {
            @$body['SerialNumber'] = $request->serialNumber;
        }

        if (null !== $request->terminalGroupId) {
            @$body['TerminalGroupId'] = $request->terminalGroupId;
        }

        if (null !== $request->uuid) {
            @$body['Uuid'] = $request->uuid;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListTerminal',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListTerminalResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询终端列表.
     *
     * @param request - ListTerminalRequest
     *
     * @returns ListTerminalResponse
     *
     * @param ListTerminalRequest $request
     *
     * @return ListTerminalResponse
     */
    public function listTerminal($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listTerminalWithOptions($request, $runtime);
    }

    /**
     * Queries the distribution of endpoint versions.
     *
     * @param request - ListVersionDistributionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListVersionDistributionResponse
     *
     * @param ListVersionDistributionRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return ListVersionDistributionResponse
     */
    public function listVersionDistributionWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clientType) {
            @$body['ClientType'] = $request->clientType;
        }

        if (null !== $request->inManage) {
            @$body['InManage'] = $request->inManage;
        }

        if (null !== $request->mainBizType) {
            @$body['MainBizType'] = $request->mainBizType;
        }

        if (null !== $request->model) {
            @$body['Model'] = $request->model;
        }

        if (null !== $request->versionType) {
            @$body['VersionType'] = $request->versionType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListVersionDistribution',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListVersionDistributionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the distribution of endpoint versions.
     *
     * @param request - ListVersionDistributionRequest
     *
     * @returns ListVersionDistributionResponse
     *
     * @param ListVersionDistributionRequest $request
     *
     * @return ListVersionDistributionResponse
     */
    public function listVersionDistribution($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listVersionDistributionWithOptions($request, $runtime);
    }

    /**
     * 向终端发送运维命令.
     *
     * @param request - SendOpsMessageToTerminalsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SendOpsMessageToTerminalsResponse
     *
     * @param SendOpsMessageToTerminalsRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return SendOpsMessageToTerminalsResponse
     */
    public function sendOpsMessageToTerminalsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->delay) {
            @$query['Delay'] = $request->delay;
        }

        $body = [];
        if (null !== $request->msg) {
            @$body['Msg'] = $request->msg;
        }

        if (null !== $request->opDomain) {
            @$body['OpDomain'] = $request->opDomain;
        }

        if (null !== $request->opsAction) {
            @$body['OpsAction'] = $request->opsAction;
        }

        $bodyFlat = [];
        if (null !== $request->uuids) {
            @$bodyFlat['Uuids'] = $request->uuids;
        }

        if (null !== $request->waitForAck) {
            @$body['WaitForAck'] = $request->waitForAck;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SendOpsMessageToTerminals',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SendOpsMessageToTerminalsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 向终端发送运维命令.
     *
     * @param request - SendOpsMessageToTerminalsRequest
     *
     * @returns SendOpsMessageToTerminalsResponse
     *
     * @param SendOpsMessageToTerminalsRequest $request
     *
     * @return SendOpsMessageToTerminalsResponse
     */
    public function sendOpsMessageToTerminals($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sendOpsMessageToTerminalsWithOptions($request, $runtime);
    }

    /**
     * Sets the location remark.
     *
     * @param request - SetLocationInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetLocationInfoResponse
     *
     * @param SetLocationInfoRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return SetLocationInfoResponse
     */
    public function setLocationInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->locationInfo) {
            @$body['LocationInfo'] = $request->locationInfo;
        }

        if (null !== $request->serialNumber) {
            @$body['SerialNumber'] = $request->serialNumber;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SetLocationInfo',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetLocationInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets the location remark.
     *
     * @param request - SetLocationInfoRequest
     *
     * @returns SetLocationInfoResponse
     *
     * @param SetLocationInfoRequest $request
     *
     * @return SetLocationInfoResponse
     */
    public function setLocationInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setLocationInfoWithOptions($request, $runtime);
    }

    /**
     * 解绑免账号登录用户.
     *
     * @param request - UnbindAccountLessLoginUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UnbindAccountLessLoginUserResponse
     *
     * @param UnbindAccountLessLoginUserRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return UnbindAccountLessLoginUserResponse
     */
    public function unbindAccountLessLoginUserWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->serialNumber) {
            @$body['SerialNumber'] = $request->serialNumber;
        }

        if (null !== $request->uuid) {
            @$body['Uuid'] = $request->uuid;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UnbindAccountLessLoginUser',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UnbindAccountLessLoginUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 解绑免账号登录用户.
     *
     * @param request - UnbindAccountLessLoginUserRequest
     *
     * @returns UnbindAccountLessLoginUserResponse
     *
     * @param UnbindAccountLessLoginUserRequest $request
     *
     * @return UnbindAccountLessLoginUserResponse
     */
    public function unbindAccountLessLoginUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->unbindAccountLessLoginUserWithOptions($request, $runtime);
    }

    /**
     * Dissociates the specified custom access domain name.
     *
     * @param request - UnbindCustomDomainRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UnbindCustomDomainResponse
     *
     * @param UnbindCustomDomainRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return UnbindCustomDomainResponse
     */
    public function unbindCustomDomainWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->customDomain) {
            @$body['CustomDomain'] = $request->customDomain;
        }

        if (null !== $request->mainBizType) {
            @$body['MainBizType'] = $request->mainBizType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UnbindCustomDomain',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UnbindCustomDomainResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Dissociates the specified custom access domain name.
     *
     * @param request - UnbindCustomDomainRequest
     *
     * @returns UnbindCustomDomainResponse
     *
     * @param UnbindCustomDomainRequest $request
     *
     * @return UnbindCustomDomainResponse
     */
    public function unbindCustomDomain($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->unbindCustomDomainWithOptions($request, $runtime);
    }

    /**
     * 解绑免密登录用户.
     *
     * @param request - UnbindPasswordFreeLoginUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UnbindPasswordFreeLoginUserResponse
     *
     * @param UnbindPasswordFreeLoginUserRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return UnbindPasswordFreeLoginUserResponse
     */
    public function unbindPasswordFreeLoginUserWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->mainBizType) {
            @$body['MainBizType'] = $request->mainBizType;
        }

        if (null !== $request->serialNumber) {
            @$body['SerialNumber'] = $request->serialNumber;
        }

        if (null !== $request->uuid) {
            @$body['Uuid'] = $request->uuid;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UnbindPasswordFreeLoginUser',
            'version' => '2021-04-20',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UnbindPasswordFreeLoginUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 解绑免密登录用户.
     *
     * @param request - UnbindPasswordFreeLoginUserRequest
     *
     * @returns UnbindPasswordFreeLoginUserResponse
     *
     * @param UnbindPasswordFreeLoginUserRequest $request
     *
     * @return UnbindPasswordFreeLoginUserResponse
     */
    public function unbindPasswordFreeLoginUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->unbindPasswordFreeLoginUserWithOptions($request, $runtime);
    }
}
