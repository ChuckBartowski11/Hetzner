<?php

declare(strict_types=1);

use ChuckBartowski\HetznerSdk\Client\CloudClient;
use ChuckBartowski\HetznerSdk\Exception\HetznerSdkExceptionInterface;
use ChuckBartowski\HetznerSdk\HetznerCloud;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

function hetznersdk_MetaData(): array
{
    return [
        'DisplayName' => 'Hetzner Cloud (SDK)',
        'APIVersion' => '1.1',
        'RequiresServer' => true,
    ];
}

function hetznersdk_ConfigOptions(): array
{
    return [
        'Server type' => ['Type' => 'text', 'Size' => '12', 'Default' => 'cx22', 'Description' => 'e.g. cx22, cpx31'],
        'Image' => ['Type' => 'text', 'Size' => '18', 'Default' => 'ubuntu-24.04', 'Description' => 'Image name or id'],
        'Location' => ['Type' => 'text', 'Size' => '10', 'Default' => 'fsn1', 'Description' => 'e.g. fsn1, nbg1, hel1'],
    ];
}

function hetznersdk_cloud(array $params): HetznerCloud
{
    return new HetznerCloud(new CloudClient($params['serveraccesshash'] ?: $params['serverpassword']));
}

function hetznersdk_name(array $params): string
{
    return 'whmcs-'.$params['serviceid'];
}

function hetznersdk_findId(HetznerCloud $cloud, array $params): ?int
{
    $server = $cloud->servers()->list(['name' => hetznersdk_name($params)])->first('servers');

    return \is_array($server) ? (int) ($server['id'] ?? 0) ?: null : null;
}

function hetznersdk_TestConnection(array $params): array
{
    try {
        hetznersdk_cloud($params)->servers()->list(['per_page' => 1]);

        return ['success' => true, 'error' => ''];
    } catch (HetznerSdkExceptionInterface $e) {
        return ['success' => false, 'error' => $e->getMessage()];
    }
}

function hetznersdk_CreateAccount(array $params): string
{
    try {
        $cloud = hetznersdk_cloud($params);
        $created = $cloud->servers()->create(
            hetznersdk_name($params),
            $params['configoption1'] ?: 'cx22',
            $params['configoption2'] ?: 'ubuntu-24.04',
            array_filter(['location' => $params['configoption3'] ?: null]),
        );

        if (null !== $created->action()) {
            $cloud->actions()->waitFor($created);
        }

        return 'success';
    } catch (HetznerSdkExceptionInterface $e) {
        return $e->getMessage();
    }
}

function hetznersdk_SuspendAccount(array $params): string
{
    try {
        $cloud = hetznersdk_cloud($params);
        $id = hetznersdk_findId($cloud, $params);

        if (null !== $id) {
            $cloud->servers()->powerOff($id);
        }

        return 'success';
    } catch (HetznerSdkExceptionInterface $e) {
        return $e->getMessage();
    }
}

function hetznersdk_UnsuspendAccount(array $params): string
{
    try {
        $cloud = hetznersdk_cloud($params);
        $id = hetznersdk_findId($cloud, $params);

        if (null !== $id) {
            $cloud->servers()->powerOn($id);
        }

        return 'success';
    } catch (HetznerSdkExceptionInterface $e) {
        return $e->getMessage();
    }
}

function hetznersdk_TerminateAccount(array $params): string
{
    try {
        $cloud = hetznersdk_cloud($params);
        $id = hetznersdk_findId($cloud, $params);

        if (null !== $id) {
            $cloud->servers()->remove($id);
        }

        return 'success';
    } catch (HetznerSdkExceptionInterface $e) {
        return $e->getMessage();
    }
}

function hetznersdk_Reboot(array $params): string
{
    try {
        $cloud = hetznersdk_cloud($params);
        $id = hetznersdk_findId($cloud, $params);

        if (null !== $id) {
            $cloud->servers()->reboot($id);
        }

        return 'success';
    } catch (HetznerSdkExceptionInterface $e) {
        return $e->getMessage();
    }
}
