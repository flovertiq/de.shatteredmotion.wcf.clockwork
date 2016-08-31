var gulp = require('gulp');
var tar = require('gulp-tar');
var mergeStream = require('merge-stream');
var rename = require('gulp-rename');

const PLUGIN_NAME = 'de.shatteredmotion.wcf.clockwork';

gulp.task('default', function () {
    // We only want to include the library files we actually need in the final
    // package rather then including tons of unused files (e.g. support for
    // other frameworks build into clockwork directly).
    var libraryFiles = [
        'vendor/itsgoingd/clockwork/Clockwork/DataSource/DataSource.php',
        'vendor/itsgoingd/clockwork/Clockwork/DataSource/DataSourceInterface.php',
        'vendor/itsgoingd/clockwork/Clockwork/DataSource/PhpDataSource.php',
        'vendor/itsgoingd/clockwork/Clockwork/Helpers/StackFrame.php',
        'vendor/itsgoingd/clockwork/Clockwork/Helpers/StackTrace.php',
        'vendor/itsgoingd/clockwork/Clockwork/Request/Log.php',
        'vendor/itsgoingd/clockwork/Clockwork/Request/Request.php',
        'vendor/itsgoingd/clockwork/Clockwork/Request/Timeline.php',
        'vendor/itsgoingd/clockwork/Clockwork/Storage/FileStorage.php',
        'vendor/itsgoingd/clockwork/Clockwork/Storage/Storage.php',
        'vendor/itsgoingd/clockwork/Clockwork/Storage/StorageInterface.php',
        'vendor/itsgoingd/clockwork/Clockwork/Clockwork.php',
        'vendor/psr/log/Psr/Log/AbstractLogger.php',
        'vendor/psr/log/Psr/Log/LoggerInterface.php',
        'vendor/psr/log/Psr/Log/LogLevel.php'
    ];

    var library = gulp.src(libraryFiles, { base: './vendor' })
        .pipe(rename(function(path) {
            path.dirname = 'lib/system/clockwork/library/' + path.dirname;
        }));

    var files = mergeStream(gulp.src('src/files/**'))
        .add(library)
        .pipe(tar('files.tar'));

    mergeStream(gulp.src(['src/**/*', '!src/files{,/**}']))
        .add(files)
        .pipe(tar(PLUGIN_NAME + '.tar'))
        .pipe(gulp.dest('./'));
});

gulp.task('watch', ['default'], function() {
    gulp.watch('src/**/*', ['default']);
});
