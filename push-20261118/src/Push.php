<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Push\V20261118;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Push\V20261118\Models\BindTagRequest;
use AlibabaCloud\SDK\Push\V20261118\Models\BindTagResponse;
use AlibabaCloud\SDK\Push\V20261118\Models\CancelPushRequest;
use AlibabaCloud\SDK\Push\V20261118\Models\CancelPushResponse;
use AlibabaCloud\SDK\Push\V20261118\Models\CheckCertificateRequest;
use AlibabaCloud\SDK\Push\V20261118\Models\CheckCertificateResponse;
use AlibabaCloud\SDK\Push\V20261118\Models\CheckDevicesRequest;
use AlibabaCloud\SDK\Push\V20261118\Models\CheckDevicesResponse;
use AlibabaCloud\SDK\Push\V20261118\Models\ListTagsRequest;
use AlibabaCloud\SDK\Push\V20261118\Models\ListTagsResponse;
use AlibabaCloud\SDK\Push\V20261118\Models\MassPushV2Request;
use AlibabaCloud\SDK\Push\V20261118\Models\MassPushV2Response;
use AlibabaCloud\SDK\Push\V20261118\Models\MassPushV2ShrinkRequest;
use AlibabaCloud\SDK\Push\V20261118\Models\PushV2Request;
use AlibabaCloud\SDK\Push\V20261118\Models\PushV2Response;
use AlibabaCloud\SDK\Push\V20261118\Models\PushV2ShrinkRequest;
use AlibabaCloud\SDK\Push\V20261118\Models\QueryDeviceInfoRequest;
use AlibabaCloud\SDK\Push\V20261118\Models\QueryDeviceInfoResponse;
use AlibabaCloud\SDK\Push\V20261118\Models\QueryDevicesByAccountRequest;
use AlibabaCloud\SDK\Push\V20261118\Models\QueryDevicesByAccountResponse;
use AlibabaCloud\SDK\Push\V20261118\Models\QueryDeviceStatRequest;
use AlibabaCloud\SDK\Push\V20261118\Models\QueryDeviceStatResponse;
use AlibabaCloud\SDK\Push\V20261118\Models\QueryPushRecordsRequest;
use AlibabaCloud\SDK\Push\V20261118\Models\QueryPushRecordsResponse;
use AlibabaCloud\SDK\Push\V20261118\Models\QueryPushStatByAppRequest;
use AlibabaCloud\SDK\Push\V20261118\Models\QueryPushStatByAppResponse;
use AlibabaCloud\SDK\Push\V20261118\Models\QueryPushStatByMsgRequest;
use AlibabaCloud\SDK\Push\V20261118\Models\QueryPushStatByMsgResponse;
use AlibabaCloud\SDK\Push\V20261118\Models\QueryTagsRequest;
use AlibabaCloud\SDK\Push\V20261118\Models\QueryTagsResponse;
use AlibabaCloud\SDK\Push\V20261118\Models\QueryUniqueDeviceStatRequest;
use AlibabaCloud\SDK\Push\V20261118\Models\QueryUniqueDeviceStatResponse;
use AlibabaCloud\SDK\Push\V20261118\Models\RemoveTagRequest;
use AlibabaCloud\SDK\Push\V20261118\Models\RemoveTagResponse;
use AlibabaCloud\SDK\Push\V20261118\Models\UnbindTagRequest;
use AlibabaCloud\SDK\Push\V20261118\Models\UnbindTagResponse;
use Composer\InstalledVersions;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Push extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $_endpointSource = isset($this->_endpoint) ? $this->_endpoint : null;
        $this->_productId = 'Push';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->_endpointMap = [
            'ap-northeast-1' => 'cloudpush.aliyuncs.com',
            'ap-northeast-2-pop' => 'cloudpush.aliyuncs.com',
            'ap-south-1' => 'cloudpush.aliyuncs.com',
            'ap-southeast-1' => 'cloudpush.aliyuncs.com',
            'ap-southeast-2' => 'cloudpush.aliyuncs.com',
            'ap-southeast-3' => 'cloudpush.aliyuncs.com',
            'ap-southeast-5' => 'cloudpush.aliyuncs.com',
            'cn-beijing' => 'cloudpush.aliyuncs.com',
            'cn-beijing-finance-1' => 'cloudpush.aliyuncs.com',
            'cn-beijing-finance-pop' => 'cloudpush.aliyuncs.com',
            'cn-beijing-gov-1' => 'cloudpush.aliyuncs.com',
            'cn-beijing-nu16-b01' => 'cloudpush.aliyuncs.com',
            'cn-chengdu' => 'cloudpush.aliyuncs.com',
            'cn-edge-1' => 'cloudpush.aliyuncs.com',
            'cn-fujian' => 'cloudpush.aliyuncs.com',
            'cn-haidian-cm12-c01' => 'cloudpush.aliyuncs.com',
            'cn-hangzhou' => 'cloudpush.aliyuncs.com',
            'cn-hangzhou-bj-b01' => 'cloudpush.aliyuncs.com',
            'cn-hangzhou-finance' => 'cloudpush.aliyuncs.com',
            'cn-hangzhou-internal-prod-1' => 'cloudpush.aliyuncs.com',
            'cn-hangzhou-internal-test-1' => 'cloudpush.aliyuncs.com',
            'cn-hangzhou-internal-test-2' => 'cloudpush.aliyuncs.com',
            'cn-hangzhou-internal-test-3' => 'cloudpush.aliyuncs.com',
            'cn-hangzhou-test-306' => 'cloudpush.aliyuncs.com',
            'cn-hongkong' => 'cloudpush.aliyuncs.com',
            'cn-hongkong-finance-pop' => 'cloudpush.aliyuncs.com',
            'cn-huhehaote' => 'cloudpush.aliyuncs.com',
            'cn-north-2-gov-1' => 'cloudpush.aliyuncs.com',
            'cn-qingdao' => 'cloudpush.aliyuncs.com',
            'cn-qingdao-nebula' => 'cloudpush.aliyuncs.com',
            'cn-shanghai' => 'cloudpush.aliyuncs.com',
            'cn-shanghai-et15-b01' => 'cloudpush.aliyuncs.com',
            'cn-shanghai-et2-b01' => 'cloudpush.aliyuncs.com',
            'cn-shanghai-finance-1' => 'cloudpush.aliyuncs.com',
            'cn-shanghai-inner' => 'cloudpush.aliyuncs.com',
            'cn-shanghai-internal-test-1' => 'cloudpush.aliyuncs.com',
            'cn-shenzhen' => 'cloudpush.aliyuncs.com',
            'cn-shenzhen-finance-1' => 'cloudpush.aliyuncs.com',
            'cn-shenzhen-inner' => 'cloudpush.aliyuncs.com',
            'cn-shenzhen-st4-d01' => 'cloudpush.aliyuncs.com',
            'cn-shenzhen-su18-b01' => 'cloudpush.aliyuncs.com',
            'cn-wuhan' => 'cloudpush.aliyuncs.com',
            'cn-yushanfang' => 'cloudpush.aliyuncs.com',
            'cn-zhangbei-na61-b01' => 'cloudpush.aliyuncs.com',
            'cn-zhangjiakou' => 'cloudpush.aliyuncs.com',
            'cn-zhangjiakou-na62-a01' => 'cloudpush.aliyuncs.com',
            'cn-zhengzhou-nebula-1' => 'cloudpush.aliyuncs.com',
            'eu-central-1' => 'cloudpush.aliyuncs.com',
            'eu-west-1' => 'cloudpush.aliyuncs.com',
            'eu-west-1-oxs' => 'cloudpush.aliyuncs.com',
            'me-east-1' => 'cloudpush.aliyuncs.com',
            'rus-west-1-pop' => 'cloudpush.aliyuncs.com',
            'us-east-1' => 'cloudpush.aliyuncs.com',
            'us-west-1' => 'cloudpush.aliyuncs.com',
        ];
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('push', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
        if (isset($this->_attributeMap)) {
            if (null === $this->_attributeMap->key) {
                $this->_attributeMap->key = [];
            }
            $this->_attributeMap->key['productVersion'] = 'u';
            if (class_exists('\Composer\InstalledVersions')) {
                try {
                    if (InstalledVersions::isInstalled('alibabacloud/push-20261118')) {
                        $this->_attributeMap->key['productVersion'] = InstalledVersions::getPrettyVersion('alibabacloud/push-20261118') ?: 'u';
                    }
                } catch (\Exception $e) {
                }
            }
            if (!isset($this->_endpoint) || !$this->_endpoint) {
                $this->_attributeMap->key['endpointSource'] = 'u';
            } elseif ($this->_endpoint !== $_endpointSource) {
                $this->_attributeMap->key['endpointSource'] = 'l';
            } else {
                $this->_attributeMap->key['endpointSource'] = 'p';
            }
        }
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
     * 绑定标签.
     *
     * @remarks
     * 将指定标签（Tag）绑定到目标设备，便于后续在 `PushV2` 中按标签条件圈选人群发送推送。
     * - **国际地域重要约束**：`KeyType` 当前**仅支持 `DEVICE`**（按设备维度绑定）；传入 `ACCOUNT` 将返回 `InvalidKeyType.Format`，传入 `ALIAS` 将返回 `RegionUnsupported`。
     * - 单次请求 `ClientKey` 最多传入 **1,000** 个设备 ID，`TagName` 最多传入 **100** 个标签（单个标签长度不超过 128 个字符）。
     * - 单个设备最多绑定 **128** 个标签，单个应用最多创建 **10,000** 个活跃标签；重复绑定相同标签时系统自动幂等去重。
     * - 若目标标签刚通过 `RemoveTag` 发起删除且仍处于异步清理冷却期，重新绑定该同名标签将返回 `TagInDeleting`（HTTP 405）。
     *
     * @param request - BindTagRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BindTagResponse
     *
     * @param BindTagRequest $request
     * @param RuntimeOptions $runtime
     *
     * @return BindTagResponse
     */
    public function bindTagWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appKey) {
            @$query['AppKey'] = $request->appKey;
        }

        if (null !== $request->clientKey) {
            @$query['ClientKey'] = $request->clientKey;
        }

        if (null !== $request->keyType) {
            @$query['KeyType'] = $request->keyType;
        }

        if (null !== $request->tagName) {
            @$query['TagName'] = $request->tagName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'BindTag',
            'version' => '2026-11-18',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return BindTagResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 绑定标签.
     *
     * @remarks
     * 将指定标签（Tag）绑定到目标设备，便于后续在 `PushV2` 中按标签条件圈选人群发送推送。
     * - **国际地域重要约束**：`KeyType` 当前**仅支持 `DEVICE`**（按设备维度绑定）；传入 `ACCOUNT` 将返回 `InvalidKeyType.Format`，传入 `ALIAS` 将返回 `RegionUnsupported`。
     * - 单次请求 `ClientKey` 最多传入 **1,000** 个设备 ID，`TagName` 最多传入 **100** 个标签（单个标签长度不超过 128 个字符）。
     * - 单个设备最多绑定 **128** 个标签，单个应用最多创建 **10,000** 个活跃标签；重复绑定相同标签时系统自动幂等去重。
     * - 若目标标签刚通过 `RemoveTag` 发起删除且仍处于异步清理冷却期，重新绑定该同名标签将返回 `TagInDeleting`（HTTP 405）。
     *
     * @param request - BindTagRequest
     *
     * @returns BindTagResponse
     *
     * @param BindTagRequest $request
     *
     * @return BindTagResponse
     */
    public function bindTag($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->bindTagWithOptions($request, $runtime);
    }

    /**
     * 取消定时推送任务
     *
     * @remarks
     * 用于取消通过 `PushV2` 或 `MassPushV2` 创建且尚未开始下发的定时推送任务（`SCHEDULED`），也可用于终止进行中的持续推送任务（`CONTINUOUS_OPEN`）。
     * - 本接口适用于国际地域（`Version=2026-11-18`，仅支持 HTTPS），需传入与创建任务时一致的 `AppKey` 与 `MessageId`。
     * - 仅当任务处于可取消状态时操作生效，并同步释放关联配额预留；若任务已开始下发、已完成或已取消，接口将返回 `TaskNotCancellable`（HTTP 409）。
     *
     * @param request - CancelPushRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CancelPushResponse
     *
     * @param CancelPushRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return CancelPushResponse
     */
    public function cancelPushWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appKey) {
            @$query['AppKey'] = $request->appKey;
        }

        if (null !== $request->messageId) {
            @$query['MessageId'] = $request->messageId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CancelPush',
            'version' => '2026-11-18',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CancelPushResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 取消定时推送任务
     *
     * @remarks
     * 用于取消通过 `PushV2` 或 `MassPushV2` 创建且尚未开始下发的定时推送任务（`SCHEDULED`），也可用于终止进行中的持续推送任务（`CONTINUOUS_OPEN`）。
     * - 本接口适用于国际地域（`Version=2026-11-18`，仅支持 HTTPS），需传入与创建任务时一致的 `AppKey` 与 `MessageId`。
     * - 仅当任务处于可取消状态时操作生效，并同步释放关联配额预留；若任务已开始下发、已完成或已取消，接口将返回 `TaskNotCancellable`（HTTP 409）。
     *
     * @param request - CancelPushRequest
     *
     * @returns CancelPushResponse
     *
     * @param CancelPushRequest $request
     *
     * @return CancelPushResponse
     */
    public function cancelPush($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->cancelPushWithOptions($request, $runtime);
    }

    /**
     * 检查应用推送证书配置状态
     *
     * @remarks
     * 查询指定应用（`AppKey`）在国际地域的 Android 厂商通道与 iOS APNs 凭据配置及有效期状态。
     * - **国际地域 `Status` 枚举说明**：`ProductionCertInfo.Status` 与 `DevelopmentCertInfo.Status` 返回 `ACTIVE`（生效中）、`EXPIRED`（已过期）、`INACTIVE`（未启用）或 `UNCONFIGURED`（未配置），请勿仅按 `ExipreTime` 大小判断证书是否可用。
     * - 当使用 APNs P8 鉴权密钥或未配置证书时，`ExipreTime` 返回 `0`；使用 P12 证书时返回 Unix 毫秒级时间戳（单位：ms）。
     * - `Android` 字段仅反映国际地域支持的厂商通道（FCM、华为、荣耀、OPPO）是否已配置可用凭据。
     *
     * @param request - CheckCertificateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CheckCertificateResponse
     *
     * @param CheckCertificateRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return CheckCertificateResponse
     */
    public function checkCertificateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appKey) {
            @$query['AppKey'] = $request->appKey;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CheckCertificate',
            'version' => '2026-11-18',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CheckCertificateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 检查应用推送证书配置状态
     *
     * @remarks
     * 查询指定应用（`AppKey`）在国际地域的 Android 厂商通道与 iOS APNs 凭据配置及有效期状态。
     * - **国际地域 `Status` 枚举说明**：`ProductionCertInfo.Status` 与 `DevelopmentCertInfo.Status` 返回 `ACTIVE`（生效中）、`EXPIRED`（已过期）、`INACTIVE`（未启用）或 `UNCONFIGURED`（未配置），请勿仅按 `ExipreTime` 大小判断证书是否可用。
     * - 当使用 APNs P8 鉴权密钥或未配置证书时，`ExipreTime` 返回 `0`；使用 P12 证书时返回 Unix 毫秒级时间戳（单位：ms）。
     * - `Android` 字段仅反映国际地域支持的厂商通道（FCM、华为、荣耀、OPPO）是否已配置可用凭据。
     *
     * @param request - CheckCertificateRequest
     *
     * @returns CheckCertificateResponse
     *
     * @param CheckCertificateRequest $request
     *
     * @return CheckCertificateResponse
     */
    public function checkCertificate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->checkCertificateWithOptions($request, $runtime);
    }

    /**
     * 批量检查设备有效性.
     *
     * @remarks
     * 用于批量检查指定设备 ID 列表在当前应用（`AppKey`）中的注册与可用状态，便于业务侧排查无效或未注册设备。
     * - 单次请求 `DeviceIds` 以英文逗号分隔，最多支持校验 **1,000** 个设备 ID。
     * - 仅校验当前地域（`ap-southeast-1`）该应用下的 Android 与 iOS 设备注册记录。
     *
     * @param request - CheckDevicesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CheckDevicesResponse
     *
     * @param CheckDevicesRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return CheckDevicesResponse
     */
    public function checkDevicesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appKey) {
            @$query['AppKey'] = $request->appKey;
        }

        if (null !== $request->deviceIds) {
            @$query['DeviceIds'] = $request->deviceIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CheckDevices',
            'version' => '2026-11-18',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CheckDevicesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 批量检查设备有效性.
     *
     * @remarks
     * 用于批量检查指定设备 ID 列表在当前应用（`AppKey`）中的注册与可用状态，便于业务侧排查无效或未注册设备。
     * - 单次请求 `DeviceIds` 以英文逗号分隔，最多支持校验 **1,000** 个设备 ID。
     * - 仅校验当前地域（`ap-southeast-1`）该应用下的 Android 与 iOS 设备注册记录。
     *
     * @param request - CheckDevicesRequest
     *
     * @returns CheckDevicesResponse
     *
     * @param CheckDevicesRequest $request
     *
     * @return CheckDevicesResponse
     */
    public function checkDevices($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->checkDevicesWithOptions($request, $runtime);
    }

    /**
     * 查询应用标签列表.
     *
     * @remarks
     * 查询指定应用（`AppKey`）下已创建的全部活跃标签名称列表。
     * - 国际地域（`2026-11-18`）默认最多返回 **10,000** 条标签记录，按标签名称字典序排列。
     * - 返回结果会自动过滤已调用 `RemoveTag` 处于异步删除中（`DELETING`）的标签以及系统内部保留标签。
     *
     * @param request - ListTagsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTagsResponse
     *
     * @param ListTagsRequest $request
     * @param RuntimeOptions  $runtime
     *
     * @return ListTagsResponse
     */
    public function listTagsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appKey) {
            @$query['AppKey'] = $request->appKey;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListTags',
            'version' => '2026-11-18',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListTagsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询应用标签列表.
     *
     * @remarks
     * 查询指定应用（`AppKey`）下已创建的全部活跃标签名称列表。
     * - 国际地域（`2026-11-18`）默认最多返回 **10,000** 条标签记录，按标签名称字典序排列。
     * - 返回结果会自动过滤已调用 `RemoveTag` 处于异步删除中（`DELETING`）的标签以及系统内部保留标签。
     *
     * @param request - ListTagsRequest
     *
     * @returns ListTagsResponse
     *
     * @param ListTagsRequest $request
     *
     * @return ListTagsResponse
     */
    public function listTags($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listTagsWithOptions($request, $runtime);
    }

    /**
     * 新版批量推送接口.
     *
     * @remarks
     * *请确保在使用该接口前，已充分了解 EMAS 移动推送产品的[收费方式和价格](https://help.aliyun.com/document_detail/434638.html)。**
     * 在短时间内需要向大量不同设备或账号分别发送差异化内容的业务场景下，直接循环单推容易触发 QPS 限流。本接口支持单次最多传入 **100** 个独立的 `PushTask` 推送任务，按顺序返回对应的 `MessageIds` 列表。
     * - 本接口适用于国际地域（新加坡 `ap-southeast-1`，API 版本 `2026-11-18`，仅支持 HTTPS），继承 `PushV2` 的全部国际地域能力与通道约束。
     * - `PushTasks` 中每条任务的 `Action` 仅支持 `PUSH_IMMEDIATELY`（立即推送）与 `SCHEDULED_PUSH`（定时推送）。
     * - 每条任务的 `Target.Type` 仅支持 `DEVICE` 与 `ACCOUNT`（国际地域默认关闭 `ALIAS`，不支持 `TAG`/`ALL`/`FILE` 及短信补发 `Options.Sms`）。
     *
     * @param tmpReq - MassPushV2Request
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns MassPushV2Response
     *
     * @param MassPushV2Request $tmpReq
     * @param RuntimeOptions    $runtime
     *
     * @return MassPushV2Response
     */
    public function massPushV2WithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new MassPushV2ShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->pushTasks) {
            $request->pushTasksShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->pushTasks, 'PushTasks', 'json');
        }

        $query = [];
        if (null !== $request->appKey) {
            @$query['AppKey'] = $request->appKey;
        }

        if (null !== $request->idempotentToken) {
            @$query['IdempotentToken'] = $request->idempotentToken;
        }

        if (null !== $request->pushTasksShrink) {
            @$query['PushTasks'] = $request->pushTasksShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'MassPushV2',
            'version' => '2026-11-18',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return MassPushV2Response::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 新版批量推送接口.
     *
     * @remarks
     * *请确保在使用该接口前，已充分了解 EMAS 移动推送产品的[收费方式和价格](https://help.aliyun.com/document_detail/434638.html)。**
     * 在短时间内需要向大量不同设备或账号分别发送差异化内容的业务场景下，直接循环单推容易触发 QPS 限流。本接口支持单次最多传入 **100** 个独立的 `PushTask` 推送任务，按顺序返回对应的 `MessageIds` 列表。
     * - 本接口适用于国际地域（新加坡 `ap-southeast-1`，API 版本 `2026-11-18`，仅支持 HTTPS），继承 `PushV2` 的全部国际地域能力与通道约束。
     * - `PushTasks` 中每条任务的 `Action` 仅支持 `PUSH_IMMEDIATELY`（立即推送）与 `SCHEDULED_PUSH`（定时推送）。
     * - 每条任务的 `Target.Type` 仅支持 `DEVICE` 与 `ACCOUNT`（国际地域默认关闭 `ALIAS`，不支持 `TAG`/`ALL`/`FILE` 及短信补发 `Options.Sms`）。
     *
     * @param request - MassPushV2Request
     *
     * @returns MassPushV2Response
     *
     * @param MassPushV2Request $request
     *
     * @return MassPushV2Response
     */
    public function massPushV2($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->massPushV2WithOptions($request, $runtime);
    }

    /**
     * 新版高级推送接口.
     *
     * @remarks
     * *请确保在使用该接口前，已充分了解 EMAS 移动推送产品的[收费方式和价格](https://help.aliyun.com/document_detail/434638.html)。**
     * 本接口适用于国际地域（新加坡 `ap-southeast-1`，API 版本 `2026-11-18`，接入点 `emaspush.ap-southeast-1.aliyuncs.com`，仅支持 HTTPS 协议），支持 **Android** 与 **iOS** 平台推送（暂不支持 HarmonyOS）。
     * - 应用按创建时所属地域严格隔离，调用时需传入归属于当前地域的 `AppKey`，跨地域调用将返回 `AppRegionMismatch`。
     * - Android 厂商通道支持 FCM、华为、荣耀与 OPPO（暂不支持小米、vivo、魅族及 Android ACCS 通道）；iOS 支持 APNs（P8/P12）与自有长连（ELS）。
     * - 国际地域暂不支持短信补发（`Options.Sms`）、别名推送（`Target.Type=ALIAS`）及纯 `NOT` 标签表达式，传入将返回 `RegionUnsupported` 或参数校验错误。
     * - 纯 FCM 透传消息载荷（`Title` + `Body` JSON）上限为 2,800 字节；全量/标签广播任务默认间隔 1 秒流控，超限返回 `Throttling.User`。
     *
     * @param tmpReq - PushV2Request
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PushV2Response
     *
     * @param PushV2Request  $tmpReq
     * @param RuntimeOptions $runtime
     *
     * @return PushV2Response
     */
    public function pushV2WithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new PushV2ShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->pushTask) {
            $request->pushTaskShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->pushTask, 'PushTask', 'json');
        }

        $query = [];
        if (null !== $request->appKey) {
            @$query['AppKey'] = $request->appKey;
        }

        if (null !== $request->idempotentToken) {
            @$query['IdempotentToken'] = $request->idempotentToken;
        }

        if (null !== $request->pushTaskShrink) {
            @$query['PushTask'] = $request->pushTaskShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'PushV2',
            'version' => '2026-11-18',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return PushV2Response::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 新版高级推送接口.
     *
     * @remarks
     * *请确保在使用该接口前，已充分了解 EMAS 移动推送产品的[收费方式和价格](https://help.aliyun.com/document_detail/434638.html)。**
     * 本接口适用于国际地域（新加坡 `ap-southeast-1`，API 版本 `2026-11-18`，接入点 `emaspush.ap-southeast-1.aliyuncs.com`，仅支持 HTTPS 协议），支持 **Android** 与 **iOS** 平台推送（暂不支持 HarmonyOS）。
     * - 应用按创建时所属地域严格隔离，调用时需传入归属于当前地域的 `AppKey`，跨地域调用将返回 `AppRegionMismatch`。
     * - Android 厂商通道支持 FCM、华为、荣耀与 OPPO（暂不支持小米、vivo、魅族及 Android ACCS 通道）；iOS 支持 APNs（P8/P12）与自有长连（ELS）。
     * - 国际地域暂不支持短信补发（`Options.Sms`）、别名推送（`Target.Type=ALIAS`）及纯 `NOT` 标签表达式，传入将返回 `RegionUnsupported` 或参数校验错误。
     * - 纯 FCM 透传消息载荷（`Title` + `Body` JSON）上限为 2,800 字节；全量/标签广播任务默认间隔 1 秒流控，超限返回 `Throttling.User`。
     *
     * @param request - PushV2Request
     *
     * @returns PushV2Response
     *
     * @param PushV2Request $request
     *
     * @return PushV2Response
     */
    public function pushV2($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->pushV2WithOptions($request, $runtime);
    }

    /**
     * 查询设备详情.
     *
     * @remarks
     * 查询单个已注册设备在当前应用（`AppKey`）下的详细信息，包括平台类型、推送开关、长连接在线态、绑定账号、标签及最近活跃时间。
     * - `DeviceType` 返回全大写平台标识（`ANDROID` 或 `IOS`），国际地域不包含 HarmonyOS 设备。
     * - `DeviceToken` 返回当前主活跃通道地址并强制进行安全脱敏展示。
     * - 国际地域暂不支持手机号绑定与别名（Alias）能力，`PhoneNumber` 与 `Alias` 默认返回空字符串；`LastOnlineTime` 采用 ISO 8601 UTC 格式。
     *
     * @param request - QueryDeviceInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryDeviceInfoResponse
     *
     * @param QueryDeviceInfoRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return QueryDeviceInfoResponse
     */
    public function queryDeviceInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appKey) {
            @$query['AppKey'] = $request->appKey;
        }

        if (null !== $request->deviceId) {
            @$query['DeviceId'] = $request->deviceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryDeviceInfo',
            'version' => '2026-11-18',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryDeviceInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询设备详情.
     *
     * @remarks
     * 查询单个已注册设备在当前应用（`AppKey`）下的详细信息，包括平台类型、推送开关、长连接在线态、绑定账号、标签及最近活跃时间。
     * - `DeviceType` 返回全大写平台标识（`ANDROID` 或 `IOS`），国际地域不包含 HarmonyOS 设备。
     * - `DeviceToken` 返回当前主活跃通道地址并强制进行安全脱敏展示。
     * - 国际地域暂不支持手机号绑定与别名（Alias）能力，`PhoneNumber` 与 `Alias` 默认返回空字符串；`LastOnlineTime` 采用 ISO 8601 UTC 格式。
     *
     * @param request - QueryDeviceInfoRequest
     *
     * @returns QueryDeviceInfoResponse
     *
     * @param QueryDeviceInfoRequest $request
     *
     * @return QueryDeviceInfoResponse
     */
    public function queryDeviceInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryDeviceInfoWithOptions($request, $runtime);
    }

    /**
     * 设备新增与留存.
     *
     * @remarks
     * 查询应用维度的每日新增设备数（`NEW`）或累计设备总数（`TOTAL`）统计数据。
     * - **统计时区与周期限制**：国际地域统一按 **UTC（零时区）** 切日，仅支持按天返回；`StartTime` 与 `EndTime` 均采用 ISO 8601 UTC 格式（`YYYY-MM-DDThh:mm:ssZ`），查询跨度最长不超过 **31 天**，且 `StartTime` 不可晚于 `EndTime` 或当前时间。
     * - `DeviceType` 支持 `ALL`、`ANDROID`、`iOS`（国际地域不包含 HarmonyOS 数据），不传默认 `ALL`。
     *
     * @param request - QueryDeviceStatRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryDeviceStatResponse
     *
     * @param QueryDeviceStatRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return QueryDeviceStatResponse
     */
    public function queryDeviceStatWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appKey) {
            @$query['AppKey'] = $request->appKey;
        }

        if (null !== $request->deviceType) {
            @$query['DeviceType'] = $request->deviceType;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->queryType) {
            @$query['QueryType'] = $request->queryType;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryDeviceStat',
            'version' => '2026-11-18',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryDeviceStatResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 设备新增与留存.
     *
     * @remarks
     * 查询应用维度的每日新增设备数（`NEW`）或累计设备总数（`TOTAL`）统计数据。
     * - **统计时区与周期限制**：国际地域统一按 **UTC（零时区）** 切日，仅支持按天返回；`StartTime` 与 `EndTime` 均采用 ISO 8601 UTC 格式（`YYYY-MM-DDThh:mm:ssZ`），查询跨度最长不超过 **31 天**，且 `StartTime` 不可晚于 `EndTime` 或当前时间。
     * - `DeviceType` 支持 `ALL`、`ANDROID`、`iOS`（国际地域不包含 HarmonyOS 数据），不传默认 `ALL`。
     *
     * @param request - QueryDeviceStatRequest
     *
     * @returns QueryDeviceStatResponse
     *
     * @param QueryDeviceStatRequest $request
     *
     * @return QueryDeviceStatResponse
     */
    public function queryDeviceStat($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryDeviceStatWithOptions($request, $runtime);
    }

    /**
     * 按账号查询绑定设备列表.
     *
     * @remarks
     * 查询指定业务账号（`Account`）在当前应用（`AppKey`）下已绑定的全部有效设备 ID 列表。
     * - `Account` 参数按 UTF-8 编码强校验，最大长度不超过 **64 字节**。
     * - 查询直接回查当前地域设备主表，返回结果按 `DeviceId` 升序排列。
     *
     * @param request - QueryDevicesByAccountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryDevicesByAccountResponse
     *
     * @param QueryDevicesByAccountRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return QueryDevicesByAccountResponse
     */
    public function queryDevicesByAccountWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->account) {
            @$query['Account'] = $request->account;
        }

        if (null !== $request->appKey) {
            @$query['AppKey'] = $request->appKey;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryDevicesByAccount',
            'version' => '2026-11-18',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryDevicesByAccountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 按账号查询绑定设备列表.
     *
     * @remarks
     * 查询指定业务账号（`Account`）在当前应用（`AppKey`）下已绑定的全部有效设备 ID 列表。
     * - `Account` 参数按 UTF-8 编码强校验，最大长度不超过 **64 字节**。
     * - 查询直接回查当前地域设备主表，返回结果按 `DeviceId` 升序排列。
     *
     * @param request - QueryDevicesByAccountRequest
     *
     * @returns QueryDevicesByAccountResponse
     *
     * @param QueryDevicesByAccountRequest $request
     *
     * @return QueryDevicesByAccountResponse
     */
    public function queryDevicesByAccount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryDevicesByAccountWithOptions($request, $runtime);
    }

    /**
     * 查询推送记录列表.
     *
     * @remarks
     * 分页查询指定应用（`AppKey`）的历史推送任务记录，支持按消息类型、目标类型、触发来源与标题/正文关键字组合筛选。
     * - `StartTime` 与 `EndTime` 为必填项，时间跨度不超过 **31 天**，底层记录默认保留约 **30 天**；所有返回时间字段（`PushTime`）均采用 ISO 8601 UTC 格式。
     * - 建议使用 `PageSize`（1~100，默认 20）配合 `NextToken` 游标翻页（兼容传统 `Page` 页码翻页）。
     * - 国际地域不包含 HarmonyOS 及 `ALIAS` 类型的历史推送记录。
     *
     * @param request - QueryPushRecordsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryPushRecordsResponse
     *
     * @param QueryPushRecordsRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return QueryPushRecordsResponse
     */
    public function queryPushRecordsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appKey) {
            @$query['AppKey'] = $request->appKey;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->keyword) {
            @$query['Keyword'] = $request->keyword;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->page) {
            @$query['Page'] = $request->page;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->pushType) {
            @$query['PushType'] = $request->pushType;
        }

        if (null !== $request->source) {
            @$query['Source'] = $request->source;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->target) {
            @$query['Target'] = $request->target;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryPushRecords',
            'version' => '2026-11-18',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryPushRecordsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询推送记录列表.
     *
     * @remarks
     * 分页查询指定应用（`AppKey`）的历史推送任务记录，支持按消息类型、目标类型、触发来源与标题/正文关键字组合筛选。
     * - `StartTime` 与 `EndTime` 为必填项，时间跨度不超过 **31 天**，底层记录默认保留约 **30 天**；所有返回时间字段（`PushTime`）均采用 ISO 8601 UTC 格式。
     * - 建议使用 `PageSize`（1~100，默认 20）配合 `NextToken` 游标翻页（兼容传统 `Page` 页码翻页）。
     * - 国际地域不包含 HarmonyOS 及 `ALIAS` 类型的历史推送记录。
     *
     * @param request - QueryPushRecordsRequest
     *
     * @returns QueryPushRecordsResponse
     *
     * @param QueryPushRecordsRequest $request
     *
     * @return QueryPushRecordsResponse
     */
    public function queryPushRecords($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryPushRecordsWithOptions($request, $runtime);
    }

    /**
     * 查询应用维度推送统计
     *
     * @remarks
     * 查询指定应用（`AppKey`）按天聚合的推送全链路统计数据（受理数、送出数、到达数、打开数、清除数）。
     * - **国际地域说明**：`Granularity` 当前仅支持 `DAY`（按天统计，T+1 生效），统一按 **UTC（零时区）** 切日；查询跨度不超过 **31 天**。
     * - 国际地域暂不支持短信补发功能，返回结果中的 5 个 `Sms*` 短信统计字段恒为空值（`null`）。
     *
     * @param request - QueryPushStatByAppRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryPushStatByAppResponse
     *
     * @param QueryPushStatByAppRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return QueryPushStatByAppResponse
     */
    public function queryPushStatByAppWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appKey) {
            @$query['AppKey'] = $request->appKey;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->granularity) {
            @$query['Granularity'] = $request->granularity;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryPushStatByApp',
            'version' => '2026-11-18',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryPushStatByAppResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询应用维度推送统计
     *
     * @remarks
     * 查询指定应用（`AppKey`）按天聚合的推送全链路统计数据（受理数、送出数、到达数、打开数、清除数）。
     * - **国际地域说明**：`Granularity` 当前仅支持 `DAY`（按天统计，T+1 生效），统一按 **UTC（零时区）** 切日；查询跨度不超过 **31 天**。
     * - 国际地域暂不支持短信补发功能，返回结果中的 5 个 `Sms*` 短信统计字段恒为空值（`null`）。
     *
     * @param request - QueryPushStatByAppRequest
     *
     * @returns QueryPushStatByAppResponse
     *
     * @param QueryPushStatByAppRequest $request
     *
     * @return QueryPushStatByAppResponse
     */
    public function queryPushStatByApp($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryPushStatByAppWithOptions($request, $runtime);
    }

    /**
     * 查询消息级推送与回执统计
     *
     * @remarks
     * 查询单条推送消息（`MessageId`）在全生命周期各阶段的汇总统计计数。
     * - **数据窗口说明**：默认返回 T+1 离线权威统计数据，保留窗口为近 **14 天**（UTC 今日前 14 天至昨日）；当日新发送尚未完成 T+1 汇总前可能返回空列表。
     * - 国际地域暂不支持短信补发，返回结果中的 5 个 `Sms*` 字段恒为空值（`null`）。
     *
     * @param request - QueryPushStatByMsgRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryPushStatByMsgResponse
     *
     * @param QueryPushStatByMsgRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return QueryPushStatByMsgResponse
     */
    public function queryPushStatByMsgWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appKey) {
            @$query['AppKey'] = $request->appKey;
        }

        if (null !== $request->messageId) {
            @$query['MessageId'] = $request->messageId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryPushStatByMsg',
            'version' => '2026-11-18',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryPushStatByMsgResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询消息级推送与回执统计
     *
     * @remarks
     * 查询单条推送消息（`MessageId`）在全生命周期各阶段的汇总统计计数。
     * - **数据窗口说明**：默认返回 T+1 离线权威统计数据，保留窗口为近 **14 天**（UTC 今日前 14 天至昨日）；当日新发送尚未完成 T+1 汇总前可能返回空列表。
     * - 国际地域暂不支持短信补发，返回结果中的 5 个 `Sms*` 字段恒为空值（`null`）。
     *
     * @param request - QueryPushStatByMsgRequest
     *
     * @returns QueryPushStatByMsgResponse
     *
     * @param QueryPushStatByMsgRequest $request
     *
     * @return QueryPushStatByMsgResponse
     */
    public function queryPushStatByMsg($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryPushStatByMsgWithOptions($request, $runtime);
    }

    /**
     * 查询对象已绑标签.
     *
     * @remarks
     * 查询单个设备在当前移动推送应用下已绑定的标签列表，自动过滤正在删除中的标签。
     * - **国际地域重要约束**：`KeyType` 当前**仅支持 `DEVICE`**；传入 `ACCOUNT` 将返回 `InvalidKeyType.Format`，传入 `ALIAS` 将返回 `RegionUnsupported`。
     * - 每次查询仅支持传入单个设备 ID（`ClientKey`）。
     *
     * @param request - QueryTagsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryTagsResponse
     *
     * @param QueryTagsRequest $request
     * @param RuntimeOptions   $runtime
     *
     * @return QueryTagsResponse
     */
    public function queryTagsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appKey) {
            @$query['AppKey'] = $request->appKey;
        }

        if (null !== $request->clientKey) {
            @$query['ClientKey'] = $request->clientKey;
        }

        if (null !== $request->keyType) {
            @$query['KeyType'] = $request->keyType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryTags',
            'version' => '2026-11-18',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryTagsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询对象已绑标签.
     *
     * @remarks
     * 查询单个设备在当前移动推送应用下已绑定的标签列表，自动过滤正在删除中的标签。
     * - **国际地域重要约束**：`KeyType` 当前**仅支持 `DEVICE`**；传入 `ACCOUNT` 将返回 `InvalidKeyType.Format`，传入 `ALIAS` 将返回 `RegionUnsupported`。
     * - 每次查询仅支持传入单个设备 ID（`ClientKey`）。
     *
     * @param request - QueryTagsRequest
     *
     * @returns QueryTagsResponse
     *
     * @param QueryTagsRequest $request
     *
     * @return QueryTagsResponse
     */
    public function queryTags($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryTagsWithOptions($request, $runtime);
    }

    /**
     * 去重设备统计
     *
     * @remarks
     * 查询应用维度的去重活跃设备统计数据（T+1 预计算口径，用于账单与活跃规模核对）。
     * - **统计时区与周期限制**：国际地域统一按 **UTC（零时区）** 切日；按 `DAY` 查询时间跨度不超过 **31 天**，按 `MONTH` 查询跨度不超过 **366 天**（超限分别返回 `InvalidPeriod.ExceedMonth` / `InvalidPeriod.ExceedYear`）。
     * - `Granularity` 区分大小写，仅支持 `DAY` 或 `MONTH`，传入其他值返回 `Invalid.Parameter`（HTTP 400）。
     *
     * @param request - QueryUniqueDeviceStatRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryUniqueDeviceStatResponse
     *
     * @param QueryUniqueDeviceStatRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return QueryUniqueDeviceStatResponse
     */
    public function queryUniqueDeviceStatWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appKey) {
            @$query['AppKey'] = $request->appKey;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->granularity) {
            @$query['Granularity'] = $request->granularity;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryUniqueDeviceStat',
            'version' => '2026-11-18',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryUniqueDeviceStatResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 去重设备统计
     *
     * @remarks
     * 查询应用维度的去重活跃设备统计数据（T+1 预计算口径，用于账单与活跃规模核对）。
     * - **统计时区与周期限制**：国际地域统一按 **UTC（零时区）** 切日；按 `DAY` 查询时间跨度不超过 **31 天**，按 `MONTH` 查询跨度不超过 **366 天**（超限分别返回 `InvalidPeriod.ExceedMonth` / `InvalidPeriod.ExceedYear`）。
     * - `Granularity` 区分大小写，仅支持 `DAY` 或 `MONTH`，传入其他值返回 `Invalid.Parameter`（HTTP 400）。
     *
     * @param request - QueryUniqueDeviceStatRequest
     *
     * @returns QueryUniqueDeviceStatResponse
     *
     * @param QueryUniqueDeviceStatRequest $request
     *
     * @return QueryUniqueDeviceStatResponse
     */
    public function queryUniqueDeviceStat($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryUniqueDeviceStatWithOptions($request, $runtime);
    }

    /**
     * 删除应用标签.
     *
     * @remarks
     * 删除当前应用（`AppKey`）下的指定标签名称。
     * - 调用成功后标签会立即标记为删除中（`DELETING`），后台将异步清理所有设备的该标签绑定关系，耗时取决于该标签绑定的设备规模。
     * - **删除冷却期提示**：在后台异步清理完成前，请勿重新绑定或重建同名标签；冷却期内调用 `BindTag` 绑定同名标签将返回 `TagInDeleting`（HTTP 405）。建议同一应用删除并重建同名标签至少间隔 5 分钟以上。
     *
     * @param request - RemoveTagRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveTagResponse
     *
     * @param RemoveTagRequest $request
     * @param RuntimeOptions   $runtime
     *
     * @return RemoveTagResponse
     */
    public function removeTagWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appKey) {
            @$query['AppKey'] = $request->appKey;
        }

        if (null !== $request->tagName) {
            @$query['TagName'] = $request->tagName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RemoveTag',
            'version' => '2026-11-18',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RemoveTagResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 删除应用标签.
     *
     * @remarks
     * 删除当前应用（`AppKey`）下的指定标签名称。
     * - 调用成功后标签会立即标记为删除中（`DELETING`），后台将异步清理所有设备的该标签绑定关系，耗时取决于该标签绑定的设备规模。
     * - **删除冷却期提示**：在后台异步清理完成前，请勿重新绑定或重建同名标签；冷却期内调用 `BindTag` 绑定同名标签将返回 `TagInDeleting`（HTTP 405）。建议同一应用删除并重建同名标签至少间隔 5 分钟以上。
     *
     * @param request - RemoveTagRequest
     *
     * @returns RemoveTagResponse
     *
     * @param RemoveTagRequest $request
     *
     * @return RemoveTagResponse
     */
    public function removeTag($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->removeTagWithOptions($request, $runtime);
    }

    /**
     * 解绑标签.
     *
     * @remarks
     * 用于解除一个或多个设备与指定标签的绑定关系，解绑后设备不再命中该标签的后续推送。
     * - **国际地域重要约束**：`KeyType` 当前**仅支持 `DEVICE`**；传入 `ACCOUNT` 将返回 `InvalidKeyType.Format`，传入 `ALIAS` 将返回 `RegionUnsupported`。
     * - 单次请求 `ClientKey` 最多支持 **1,000** 个设备 ID，`TagName` 最多支持 **100** 个标签，单个标签长度不超过 128 个字符。
     * - 解绑操作仅移除设备与标签的关联关系，不会删除应用维度的标签定义；如需彻底删除标签请调用 `RemoveTag`。
     *
     * @param request - UnbindTagRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UnbindTagResponse
     *
     * @param UnbindTagRequest $request
     * @param RuntimeOptions   $runtime
     *
     * @return UnbindTagResponse
     */
    public function unbindTagWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appKey) {
            @$query['AppKey'] = $request->appKey;
        }

        if (null !== $request->clientKey) {
            @$query['ClientKey'] = $request->clientKey;
        }

        if (null !== $request->keyType) {
            @$query['KeyType'] = $request->keyType;
        }

        if (null !== $request->tagName) {
            @$query['TagName'] = $request->tagName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UnbindTag',
            'version' => '2026-11-18',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UnbindTagResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 解绑标签.
     *
     * @remarks
     * 用于解除一个或多个设备与指定标签的绑定关系，解绑后设备不再命中该标签的后续推送。
     * - **国际地域重要约束**：`KeyType` 当前**仅支持 `DEVICE`**；传入 `ACCOUNT` 将返回 `InvalidKeyType.Format`，传入 `ALIAS` 将返回 `RegionUnsupported`。
     * - 单次请求 `ClientKey` 最多支持 **1,000** 个设备 ID，`TagName` 最多支持 **100** 个标签，单个标签长度不超过 128 个字符。
     * - 解绑操作仅移除设备与标签的关联关系，不会删除应用维度的标签定义；如需彻底删除标签请调用 `RemoveTag`。
     *
     * @param request - UnbindTagRequest
     *
     * @returns UnbindTagResponse
     *
     * @param UnbindTagRequest $request
     *
     * @return UnbindTagResponse
     */
    public function unbindTag($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->unbindTagWithOptions($request, $runtime);
    }
}
