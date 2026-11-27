<?php

namespace App\Tests\Unit\MealCourse\Application\Command\MealCourse;

use App\MealCourse\Application\Command\MealCourse\UpdateMealCourse\UpdateMealCourseCommand;
use App\MealCourse\Application\Command\MealCourse\UpdateMealCourse\UpdateMealCourseCommandHandler;
use App\MealCourse\Domain\Exceptions\MealCourseNotFoundException;
use App\MealCourse\Domain\Model\MealCourse;
use App\MealCourse\Domain\Repository\MealCourseRepositoryInterface;
use App\Shared\Domain\Exceptions\EmptyIdNotAllowedException;
use App\Shared\Domain\ValueObjects\AggregateRootId;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class UpdateMealCourseCommandHandlerTest extends TestCase
{
    private MealCourseRepositoryInterface&MockObject $repository;
    private UpdateMealCourseCommandHandler $handler;

    public function setUp(): void
    {
        $this->repository = $this->createMock(MealCourseRepositoryInterface::class);
        $this->handler = new UpdateMealCourseCommandHandler($this->repository);
    }

    /**
     * @throws EmptyIdNotAllowedException
     * @throws MealCourseNotFoundException
     */
    #[Test]
    public function it_renames_and_saves_the_meal_course(): void
    {
        $id = AggregateRootId::generateId()->toString();
        $mealCourse = MealCourse::create($id, "Starter");
        $id = $mealCourse->getId()->toString();

        $this->repository
            ->expects($this->once())
            ->method('findOne')
            ->with($id)
            ->willReturn($mealCourse);

        $this->repository
            ->expects($this->once())
            ->method('save')
            ->with($mealCourse);

        ($this->handler)(new UpdateMealCourseCommand($id, 'Main course'));
        $this->assertSame('Main course', $mealCourse->getName());
    }
}
