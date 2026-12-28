<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Csas\V20230120\Models\GetUserDeviceResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Csas\V20230120\Models\GetUserDeviceResponseBody\device\graphicsAdapterInfo;
use AlibabaCloud\SDK\Csas\V20230120\Models\GetUserDeviceResponseBody\device\historyUsers;
use AlibabaCloud\SDK\Csas\V20230120\Models\GetUserDeviceResponseBody\device\netInterfaceInfo;
use AlibabaCloud\SDK\Csas\V20230120\Models\GetUserDeviceResponseBody\device\processes;

class device extends Model
{
    /**
     * @var string
     */
    public $appStatus;

    /**
     * @var string
     */
    public $appVersion;

    /**
     * @var string
     */
    public $autoLoginStatus;

    /**
     * @var int
     */
    public $batteryHealthPercentage;

    /**
     * @var int
     */
    public $batteryRemainingPercentage;

    /**
     * @var string
     */
    public $CPU;

    /**
     * @var string
     */
    public $city;

    /**
     * @var string
     */
    public $cityEn;

    /**
     * @var string
     */
    public $cityZh;

    /**
     * @var string
     */
    public $continent;

    /**
     * @var string
     */
    public $continentEn;

    /**
     * @var string
     */
    public $continentZh;

    /**
     * @var string
     */
    public $country;

    /**
     * @var string
     */
    public $countryEn;

    /**
     * @var string
     */
    public $countryZh;

    /**
     * @var string
     */
    public $createTime;

    /**
     * @var string
     */
    public $department;

    /**
     * @var string
     */
    public $deviceBelong;

    /**
     * @var string
     */
    public $deviceModel;

    /**
     * @var string
     */
    public $deviceStatus;

    /**
     * @var string
     */
    public $deviceTag;

    /**
     * @var string
     */
    public $deviceType;

    /**
     * @var string
     */
    public $deviceVersion;

    /**
     * @var string
     */
    public $disk;

    /**
     * @var int
     */
    public $diskAvailable;

    /**
     * @var string
     */
    public $diskEncryptStatus;

    /**
     * @var string
     */
    public $diskEncryptStatusReason;

    /**
     * @var int
     */
    public $diskUsed;

    /**
     * @var string
     */
    public $dlpStatus;

    /**
     * @var string
     */
    public $edrStatus;

    /**
     * @var graphicsAdapterInfo[]
     */
    public $graphicsAdapterInfo;

    /**
     * @var historyUsers[]
     */
    public $historyUsers;

    /**
     * @var string
     */
    public $hostname;

    /**
     * @var string
     */
    public $iaStatus;

    /**
     * @var string
     */
    public $innerIP;

    /**
     * @var bool
     */
    public $joinAdDomain;

    /**
     * @var string
     */
    public $mac;

    /**
     * @var string[]
     */
    public $matchDeviceGroupIds;

    /**
     * @var string
     */
    public $memory;

    /**
     * @var string
     */
    public $nacStatus;

    /**
     * @var netInterfaceInfo[]
     */
    public $netInterfaceInfo;

    /**
     * @var string
     */
    public $paStatus;

    /**
     * @var processes[]
     */
    public $processes;

    /**
     * @var string
     */
    public $province;

    /**
     * @var string
     */
    public $provinceEn;

    /**
     * @var string
     */
    public $provinceZh;

    /**
     * @var string
     */
    public $saseUserId;

    /**
     * @var bool
     */
    public $sharingStatus;

    /**
     * @var string
     */
    public $snBaseBoard;

    /**
     * @var string
     */
    public $snBios;

    /**
     * @var string
     */
    public $snDiskDrive;

    /**
     * @var string
     */
    public $snProcessor;

    /**
     * @var string
     */
    public $snSystem;

    /**
     * @var string
     */
    public $srcIP;

    /**
     * @var int
     */
    public $terminalInfoCollectTime;

    /**
     * @var int
     */
    public $tunnelDisabledUntil;

    /**
     * @var string
     */
    public $tunnelStatus;

    /**
     * @var string
     */
    public $updateTime;

    /**
     * @var string
     */
    public $username;

    /**
     * @var string
     */
    public $workshop;
    protected $_name = [
        'appStatus' => 'AppStatus',
        'appVersion' => 'AppVersion',
        'autoLoginStatus' => 'AutoLoginStatus',
        'batteryHealthPercentage' => 'BatteryHealthPercentage',
        'batteryRemainingPercentage' => 'BatteryRemainingPercentage',
        'CPU' => 'CPU',
        'city' => 'City',
        'cityEn' => 'CityEn',
        'cityZh' => 'CityZh',
        'continent' => 'Continent',
        'continentEn' => 'ContinentEn',
        'continentZh' => 'ContinentZh',
        'country' => 'Country',
        'countryEn' => 'CountryEn',
        'countryZh' => 'CountryZh',
        'createTime' => 'CreateTime',
        'department' => 'Department',
        'deviceBelong' => 'DeviceBelong',
        'deviceModel' => 'DeviceModel',
        'deviceStatus' => 'DeviceStatus',
        'deviceTag' => 'DeviceTag',
        'deviceType' => 'DeviceType',
        'deviceVersion' => 'DeviceVersion',
        'disk' => 'Disk',
        'diskAvailable' => 'DiskAvailable',
        'diskEncryptStatus' => 'DiskEncryptStatus',
        'diskEncryptStatusReason' => 'DiskEncryptStatusReason',
        'diskUsed' => 'DiskUsed',
        'dlpStatus' => 'DlpStatus',
        'edrStatus' => 'EdrStatus',
        'graphicsAdapterInfo' => 'GraphicsAdapterInfo',
        'historyUsers' => 'HistoryUsers',
        'hostname' => 'Hostname',
        'iaStatus' => 'IaStatus',
        'innerIP' => 'InnerIP',
        'joinAdDomain' => 'JoinAdDomain',
        'mac' => 'Mac',
        'matchDeviceGroupIds' => 'MatchDeviceGroupIds',
        'memory' => 'Memory',
        'nacStatus' => 'NacStatus',
        'netInterfaceInfo' => 'NetInterfaceInfo',
        'paStatus' => 'PaStatus',
        'processes' => 'Processes',
        'province' => 'Province',
        'provinceEn' => 'ProvinceEn',
        'provinceZh' => 'ProvinceZh',
        'saseUserId' => 'SaseUserId',
        'sharingStatus' => 'SharingStatus',
        'snBaseBoard' => 'SnBaseBoard',
        'snBios' => 'SnBios',
        'snDiskDrive' => 'SnDiskDrive',
        'snProcessor' => 'SnProcessor',
        'snSystem' => 'SnSystem',
        'srcIP' => 'SrcIP',
        'terminalInfoCollectTime' => 'TerminalInfoCollectTime',
        'tunnelDisabledUntil' => 'TunnelDisabledUntil',
        'tunnelStatus' => 'TunnelStatus',
        'updateTime' => 'UpdateTime',
        'username' => 'Username',
        'workshop' => 'Workshop',
    ];

    public function validate()
    {
        if (\is_array($this->graphicsAdapterInfo)) {
            Model::validateArray($this->graphicsAdapterInfo);
        }
        if (\is_array($this->historyUsers)) {
            Model::validateArray($this->historyUsers);
        }
        if (\is_array($this->matchDeviceGroupIds)) {
            Model::validateArray($this->matchDeviceGroupIds);
        }
        if (\is_array($this->netInterfaceInfo)) {
            Model::validateArray($this->netInterfaceInfo);
        }
        if (\is_array($this->processes)) {
            Model::validateArray($this->processes);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->appStatus) {
            $res['AppStatus'] = $this->appStatus;
        }

        if (null !== $this->appVersion) {
            $res['AppVersion'] = $this->appVersion;
        }

        if (null !== $this->autoLoginStatus) {
            $res['AutoLoginStatus'] = $this->autoLoginStatus;
        }

        if (null !== $this->batteryHealthPercentage) {
            $res['BatteryHealthPercentage'] = $this->batteryHealthPercentage;
        }

        if (null !== $this->batteryRemainingPercentage) {
            $res['BatteryRemainingPercentage'] = $this->batteryRemainingPercentage;
        }

        if (null !== $this->CPU) {
            $res['CPU'] = $this->CPU;
        }

        if (null !== $this->city) {
            $res['City'] = $this->city;
        }

        if (null !== $this->cityEn) {
            $res['CityEn'] = $this->cityEn;
        }

        if (null !== $this->cityZh) {
            $res['CityZh'] = $this->cityZh;
        }

        if (null !== $this->continent) {
            $res['Continent'] = $this->continent;
        }

        if (null !== $this->continentEn) {
            $res['ContinentEn'] = $this->continentEn;
        }

        if (null !== $this->continentZh) {
            $res['ContinentZh'] = $this->continentZh;
        }

        if (null !== $this->country) {
            $res['Country'] = $this->country;
        }

        if (null !== $this->countryEn) {
            $res['CountryEn'] = $this->countryEn;
        }

        if (null !== $this->countryZh) {
            $res['CountryZh'] = $this->countryZh;
        }

        if (null !== $this->createTime) {
            $res['CreateTime'] = $this->createTime;
        }

        if (null !== $this->department) {
            $res['Department'] = $this->department;
        }

        if (null !== $this->deviceBelong) {
            $res['DeviceBelong'] = $this->deviceBelong;
        }

        if (null !== $this->deviceModel) {
            $res['DeviceModel'] = $this->deviceModel;
        }

        if (null !== $this->deviceStatus) {
            $res['DeviceStatus'] = $this->deviceStatus;
        }

        if (null !== $this->deviceTag) {
            $res['DeviceTag'] = $this->deviceTag;
        }

        if (null !== $this->deviceType) {
            $res['DeviceType'] = $this->deviceType;
        }

        if (null !== $this->deviceVersion) {
            $res['DeviceVersion'] = $this->deviceVersion;
        }

        if (null !== $this->disk) {
            $res['Disk'] = $this->disk;
        }

        if (null !== $this->diskAvailable) {
            $res['DiskAvailable'] = $this->diskAvailable;
        }

        if (null !== $this->diskEncryptStatus) {
            $res['DiskEncryptStatus'] = $this->diskEncryptStatus;
        }

        if (null !== $this->diskEncryptStatusReason) {
            $res['DiskEncryptStatusReason'] = $this->diskEncryptStatusReason;
        }

        if (null !== $this->diskUsed) {
            $res['DiskUsed'] = $this->diskUsed;
        }

        if (null !== $this->dlpStatus) {
            $res['DlpStatus'] = $this->dlpStatus;
        }

        if (null !== $this->edrStatus) {
            $res['EdrStatus'] = $this->edrStatus;
        }

        if (null !== $this->graphicsAdapterInfo) {
            if (\is_array($this->graphicsAdapterInfo)) {
                $res['GraphicsAdapterInfo'] = [];
                $n1 = 0;
                foreach ($this->graphicsAdapterInfo as $item1) {
                    $res['GraphicsAdapterInfo'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->historyUsers) {
            if (\is_array($this->historyUsers)) {
                $res['HistoryUsers'] = [];
                $n1 = 0;
                foreach ($this->historyUsers as $item1) {
                    $res['HistoryUsers'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->hostname) {
            $res['Hostname'] = $this->hostname;
        }

        if (null !== $this->iaStatus) {
            $res['IaStatus'] = $this->iaStatus;
        }

        if (null !== $this->innerIP) {
            $res['InnerIP'] = $this->innerIP;
        }

        if (null !== $this->joinAdDomain) {
            $res['JoinAdDomain'] = $this->joinAdDomain;
        }

        if (null !== $this->mac) {
            $res['Mac'] = $this->mac;
        }

        if (null !== $this->matchDeviceGroupIds) {
            if (\is_array($this->matchDeviceGroupIds)) {
                $res['MatchDeviceGroupIds'] = [];
                $n1 = 0;
                foreach ($this->matchDeviceGroupIds as $item1) {
                    $res['MatchDeviceGroupIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->memory) {
            $res['Memory'] = $this->memory;
        }

        if (null !== $this->nacStatus) {
            $res['NacStatus'] = $this->nacStatus;
        }

        if (null !== $this->netInterfaceInfo) {
            if (\is_array($this->netInterfaceInfo)) {
                $res['NetInterfaceInfo'] = [];
                $n1 = 0;
                foreach ($this->netInterfaceInfo as $item1) {
                    $res['NetInterfaceInfo'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->paStatus) {
            $res['PaStatus'] = $this->paStatus;
        }

        if (null !== $this->processes) {
            if (\is_array($this->processes)) {
                $res['Processes'] = [];
                $n1 = 0;
                foreach ($this->processes as $item1) {
                    $res['Processes'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->province) {
            $res['Province'] = $this->province;
        }

        if (null !== $this->provinceEn) {
            $res['ProvinceEn'] = $this->provinceEn;
        }

        if (null !== $this->provinceZh) {
            $res['ProvinceZh'] = $this->provinceZh;
        }

        if (null !== $this->saseUserId) {
            $res['SaseUserId'] = $this->saseUserId;
        }

        if (null !== $this->sharingStatus) {
            $res['SharingStatus'] = $this->sharingStatus;
        }

        if (null !== $this->snBaseBoard) {
            $res['SnBaseBoard'] = $this->snBaseBoard;
        }

        if (null !== $this->snBios) {
            $res['SnBios'] = $this->snBios;
        }

        if (null !== $this->snDiskDrive) {
            $res['SnDiskDrive'] = $this->snDiskDrive;
        }

        if (null !== $this->snProcessor) {
            $res['SnProcessor'] = $this->snProcessor;
        }

        if (null !== $this->snSystem) {
            $res['SnSystem'] = $this->snSystem;
        }

        if (null !== $this->srcIP) {
            $res['SrcIP'] = $this->srcIP;
        }

        if (null !== $this->terminalInfoCollectTime) {
            $res['TerminalInfoCollectTime'] = $this->terminalInfoCollectTime;
        }

        if (null !== $this->tunnelDisabledUntil) {
            $res['TunnelDisabledUntil'] = $this->tunnelDisabledUntil;
        }

        if (null !== $this->tunnelStatus) {
            $res['TunnelStatus'] = $this->tunnelStatus;
        }

        if (null !== $this->updateTime) {
            $res['UpdateTime'] = $this->updateTime;
        }

        if (null !== $this->username) {
            $res['Username'] = $this->username;
        }

        if (null !== $this->workshop) {
            $res['Workshop'] = $this->workshop;
        }

        return $res;
    }

    public function toMap($noStream = false)
    {
        return $this->toArray($noStream);
    }

    public static function fromMap($map = [])
    {
        $model = new self();
        if (isset($map['AppStatus'])) {
            $model->appStatus = $map['AppStatus'];
        }

        if (isset($map['AppVersion'])) {
            $model->appVersion = $map['AppVersion'];
        }

        if (isset($map['AutoLoginStatus'])) {
            $model->autoLoginStatus = $map['AutoLoginStatus'];
        }

        if (isset($map['BatteryHealthPercentage'])) {
            $model->batteryHealthPercentage = $map['BatteryHealthPercentage'];
        }

        if (isset($map['BatteryRemainingPercentage'])) {
            $model->batteryRemainingPercentage = $map['BatteryRemainingPercentage'];
        }

        if (isset($map['CPU'])) {
            $model->CPU = $map['CPU'];
        }

        if (isset($map['City'])) {
            $model->city = $map['City'];
        }

        if (isset($map['CityEn'])) {
            $model->cityEn = $map['CityEn'];
        }

        if (isset($map['CityZh'])) {
            $model->cityZh = $map['CityZh'];
        }

        if (isset($map['Continent'])) {
            $model->continent = $map['Continent'];
        }

        if (isset($map['ContinentEn'])) {
            $model->continentEn = $map['ContinentEn'];
        }

        if (isset($map['ContinentZh'])) {
            $model->continentZh = $map['ContinentZh'];
        }

        if (isset($map['Country'])) {
            $model->country = $map['Country'];
        }

        if (isset($map['CountryEn'])) {
            $model->countryEn = $map['CountryEn'];
        }

        if (isset($map['CountryZh'])) {
            $model->countryZh = $map['CountryZh'];
        }

        if (isset($map['CreateTime'])) {
            $model->createTime = $map['CreateTime'];
        }

        if (isset($map['Department'])) {
            $model->department = $map['Department'];
        }

        if (isset($map['DeviceBelong'])) {
            $model->deviceBelong = $map['DeviceBelong'];
        }

        if (isset($map['DeviceModel'])) {
            $model->deviceModel = $map['DeviceModel'];
        }

        if (isset($map['DeviceStatus'])) {
            $model->deviceStatus = $map['DeviceStatus'];
        }

        if (isset($map['DeviceTag'])) {
            $model->deviceTag = $map['DeviceTag'];
        }

        if (isset($map['DeviceType'])) {
            $model->deviceType = $map['DeviceType'];
        }

        if (isset($map['DeviceVersion'])) {
            $model->deviceVersion = $map['DeviceVersion'];
        }

        if (isset($map['Disk'])) {
            $model->disk = $map['Disk'];
        }

        if (isset($map['DiskAvailable'])) {
            $model->diskAvailable = $map['DiskAvailable'];
        }

        if (isset($map['DiskEncryptStatus'])) {
            $model->diskEncryptStatus = $map['DiskEncryptStatus'];
        }

        if (isset($map['DiskEncryptStatusReason'])) {
            $model->diskEncryptStatusReason = $map['DiskEncryptStatusReason'];
        }

        if (isset($map['DiskUsed'])) {
            $model->diskUsed = $map['DiskUsed'];
        }

        if (isset($map['DlpStatus'])) {
            $model->dlpStatus = $map['DlpStatus'];
        }

        if (isset($map['EdrStatus'])) {
            $model->edrStatus = $map['EdrStatus'];
        }

        if (isset($map['GraphicsAdapterInfo'])) {
            if (!empty($map['GraphicsAdapterInfo'])) {
                $model->graphicsAdapterInfo = [];
                $n1 = 0;
                foreach ($map['GraphicsAdapterInfo'] as $item1) {
                    $model->graphicsAdapterInfo[$n1] = graphicsAdapterInfo::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['HistoryUsers'])) {
            if (!empty($map['HistoryUsers'])) {
                $model->historyUsers = [];
                $n1 = 0;
                foreach ($map['HistoryUsers'] as $item1) {
                    $model->historyUsers[$n1] = historyUsers::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Hostname'])) {
            $model->hostname = $map['Hostname'];
        }

        if (isset($map['IaStatus'])) {
            $model->iaStatus = $map['IaStatus'];
        }

        if (isset($map['InnerIP'])) {
            $model->innerIP = $map['InnerIP'];
        }

        if (isset($map['JoinAdDomain'])) {
            $model->joinAdDomain = $map['JoinAdDomain'];
        }

        if (isset($map['Mac'])) {
            $model->mac = $map['Mac'];
        }

        if (isset($map['MatchDeviceGroupIds'])) {
            if (!empty($map['MatchDeviceGroupIds'])) {
                $model->matchDeviceGroupIds = [];
                $n1 = 0;
                foreach ($map['MatchDeviceGroupIds'] as $item1) {
                    $model->matchDeviceGroupIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Memory'])) {
            $model->memory = $map['Memory'];
        }

        if (isset($map['NacStatus'])) {
            $model->nacStatus = $map['NacStatus'];
        }

        if (isset($map['NetInterfaceInfo'])) {
            if (!empty($map['NetInterfaceInfo'])) {
                $model->netInterfaceInfo = [];
                $n1 = 0;
                foreach ($map['NetInterfaceInfo'] as $item1) {
                    $model->netInterfaceInfo[$n1] = netInterfaceInfo::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['PaStatus'])) {
            $model->paStatus = $map['PaStatus'];
        }

        if (isset($map['Processes'])) {
            if (!empty($map['Processes'])) {
                $model->processes = [];
                $n1 = 0;
                foreach ($map['Processes'] as $item1) {
                    $model->processes[$n1] = processes::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Province'])) {
            $model->province = $map['Province'];
        }

        if (isset($map['ProvinceEn'])) {
            $model->provinceEn = $map['ProvinceEn'];
        }

        if (isset($map['ProvinceZh'])) {
            $model->provinceZh = $map['ProvinceZh'];
        }

        if (isset($map['SaseUserId'])) {
            $model->saseUserId = $map['SaseUserId'];
        }

        if (isset($map['SharingStatus'])) {
            $model->sharingStatus = $map['SharingStatus'];
        }

        if (isset($map['SnBaseBoard'])) {
            $model->snBaseBoard = $map['SnBaseBoard'];
        }

        if (isset($map['SnBios'])) {
            $model->snBios = $map['SnBios'];
        }

        if (isset($map['SnDiskDrive'])) {
            $model->snDiskDrive = $map['SnDiskDrive'];
        }

        if (isset($map['SnProcessor'])) {
            $model->snProcessor = $map['SnProcessor'];
        }

        if (isset($map['SnSystem'])) {
            $model->snSystem = $map['SnSystem'];
        }

        if (isset($map['SrcIP'])) {
            $model->srcIP = $map['SrcIP'];
        }

        if (isset($map['TerminalInfoCollectTime'])) {
            $model->terminalInfoCollectTime = $map['TerminalInfoCollectTime'];
        }

        if (isset($map['TunnelDisabledUntil'])) {
            $model->tunnelDisabledUntil = $map['TunnelDisabledUntil'];
        }

        if (isset($map['TunnelStatus'])) {
            $model->tunnelStatus = $map['TunnelStatus'];
        }

        if (isset($map['UpdateTime'])) {
            $model->updateTime = $map['UpdateTime'];
        }

        if (isset($map['Username'])) {
            $model->username = $map['Username'];
        }

        if (isset($map['Workshop'])) {
            $model->workshop = $map['Workshop'];
        }

        return $model;
    }
}
