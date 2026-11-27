<?php
namespace App\Identity\Presentation\Http\Resource;

use App\Identity\Application\Query\Account\AccountDto;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

final readonly class AccountResource
{
    public const string TYPE = 'account';

    public function __construct(private UrlGeneratorInterface $urlGenerator)
    {}

    public function selfUrl(string $id): string
    {
        return $this->urlGenerator->generate('account_get_instance', ['id' => $id], \Symfony\Component\Routing\Generator\UrlGeneratorInterface::ABSOLUTE_URL);
    }

    public function listUrl(int $offset, int $limit): string
    {
        return $this->urlGenerator->generate(
            name: 'account_list',
            parameters: ['page' => ['offset' => $offset, 'limit' => $limit]],
            referenceType:UrlGeneratorInterface::ABSOLUTE_URL
        );
    }

    private function resourceObject(AccountDto $accountDto): array
    {
        return [
            'type' => self::TYPE,
            'id' => $accountDto->id,
            'attributes' => [
                'name' => $accountDto->name,
                'description' => $accountDto->description,
                'createdAt' => $accountDto->createdAt,
                'updatedAt' => $accountDto->updatedAt,
            ],
            'links' => [
                'self' => $this->selfUrl($accountDto->id),
            ],
        ];
    }

    public function collection(array $items, int $offset, int $limit): array
    {
        return [
            'links' => [
                'self' => $this->listUrl($offset, $limit),
                'first' => $this->listUrl(0, $limit),
                'prev' => $offset > 0 ? $this->listUrl(max(0, $offset - $limit), $limit) : null,
                'next' => $limit > 0 && count($items) === $limit ? $this->listUrl($offset + $limit, $limit) : null,
            ],
            'data' => array_map($this->resourceObject(...), $items)
        ];
    }

    public function item(AccountDto $accountDto): array
    {
        return [
            'links' => ['self' => $this->selfUrl($accountDto->id)],
            'data' => $this->resourceObject($accountDto),
        ];
    }

    public function itemReference(string $id): array
    {
        return [
            'links' => ['self' => $this->selfUrl($id)],
            'data' => [
                'type' => self::TYPE,
                'id' => $id,
                'links' => ['self' => $this->selfUrl($id)],
                'attributes' => [
                    'id' => $id,
                ],
            ]
        ];
    }
}
